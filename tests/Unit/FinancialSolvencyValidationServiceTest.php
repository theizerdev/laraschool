<?php

namespace Tests\Unit;

use App\Models\ConceptoPago;
use App\Models\EducationalLevel;
use App\Models\Empresa;
use App\Models\Matricula;
use App\Models\Pago;
use App\Models\PagoDetalle;
use App\Models\PaymentSchedule;
use App\Models\Programa;
use App\Models\SchoolPeriod;
use App\Models\Student;
use App\Models\Sucursal;
use App\Models\Turno;
use App\Models\User;
use App\Livewire\Admin\Matriculas\Index as MatriculasIndex;
use App\Livewire\Admin\Students\Index as StudentsIndex;
use App\Services\FinancialSolvencyValidationService;
use App\Services\MorosidadCalculationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class FinancialSolvencyValidationServiceTest extends TestCase
{
    use RefreshDatabase;

    private function baseData(): array
    {
        $empresa = Empresa::create([
            'razon_social' => 'Demo',
            'documento' => 'J-00000000-0',
            'status' => true,
        ]);

        $sucursal = Sucursal::create([
            'empresa_id' => $empresa->id,
            'nombre' => 'Principal',
            'status' => true,
        ]);

        $user = User::factory()->create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
        ]);

        $nivel = EducationalLevel::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'nombre' => 'Primaria',
            'status' => true,
        ]);

        $programa = Programa::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'nombre' => 'Primaria A',
            'nivel_educativo_id' => $nivel->id,
            'activo' => true,
        ]);

        $turno = Turno::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'nombre' => 'Mañana',
            'descripcion' => 'Mañana',
            'hora_inicio' => '08:00:00',
            'hora_fin' => '12:00:00',
            'status' => 1,
        ]);

        $periodoAnterior = SchoolPeriod::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'name' => '2025-2026',
            'start_date' => now()->subYear()->startOfMonth()->toDateString(),
            'end_date' => now()->subMonths(2)->endOfMonth()->toDateString(),
            'is_current' => false,
            'is_active' => true,
        ]);

        $periodoNuevo = SchoolPeriod::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'name' => '2026-2027',
            'start_date' => now()->addMonth()->startOfMonth()->toDateString(),
            'end_date' => now()->addYear()->endOfMonth()->toDateString(),
            'is_current' => true,
            'is_active' => true,
        ]);

        $student = Student::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'fecha_nacimiento' => now()->subYears(12)->toDateString(),
            'codigo' => 'STU00001',
            'documento_identidad' => 'V-12345678',
            'grado' => '1',
            'seccion' => 'A',
            'nivel_educativo_id' => $nivel->id,
            'turno_id' => $turno->id,
            'school_periods_id' => $periodoAnterior->id,
            'status' => true,
        ]);

        $matriculaAnterior = Matricula::create([
            'empresa_id' => $empresa->id,
            'sucursal_id' => $sucursal->id,
            'estudiante_id' => $student->id,
            'programa_id' => $programa->id,
            'periodo_id' => $periodoAnterior->id,
            'fecha_matricula' => now()->subMonths(6)->toDateString(),
            'estado' => 'activo',
            'solvente' => true,
            'costo' => 100,
            'cuota_inicial' => 20,
            'numero_cuotas' => 4,
        ]);

        return compact('empresa', 'sucursal', 'user', 'nivel', 'programa', 'turno', 'periodoAnterior', 'periodoNuevo', 'student', 'matriculaAnterior');
    }

    public function test_estudiante_solvente_puede_matricular_siguiente_periodo(): void
    {
        $data = $this->baseData();

        PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 0,
            'monto' => 20,
            'monto_pagado' => 20,
            'fecha_vencimiento' => now()->subMonths(6)->toDateString(),
            'estado' => 'pagado',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $service = app(FinancialSolvencyValidationService::class);
        $result = $service->validateForEnrollment(
            $data['student']->id,
            $data['periodoNuevo']->id,
            $data['empresa']->id,
            $data['sucursal']->id
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['solvente']);
        $this->assertSame(0.0, (float) $result['total_adeudado']);
    }

    public function test_estudiante_con_deuda_parcial_no_puede_matricular(): void
    {
        $data = $this->baseData();

        PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 1,
            'monto' => 100,
            'monto_pagado' => 50,
            'fecha_vencimiento' => now()->subDays(10)->toDateString(),
            'estado' => 'pendiente',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $service = app(FinancialSolvencyValidationService::class);
        $result = $service->validateForEnrollment(
            $data['student']->id,
            $data['periodoNuevo']->id,
            $data['empresa']->id,
            $data['sucursal']->id
        );

        $this->assertTrue($result['ok']);
        $this->assertFalse($result['solvente']);
        $this->assertSame(57.0, (float) $result['total_adeudado']);
        $this->assertNotEmpty($result['detalles']);
    }

    public function test_estudiante_con_deuda_total_no_puede_matricular(): void
    {
        $data = $this->baseData();

        PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 0,
            'monto' => 20,
            'monto_pagado' => 0,
            'fecha_vencimiento' => now()->subDays(30)->toDateString(),
            'estado' => 'pendiente',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 2,
            'monto' => 80,
            'monto_pagado' => 0,
            'fecha_vencimiento' => now()->subDays(5)->toDateString(),
            'estado' => 'pendiente',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $service = app(FinancialSolvencyValidationService::class);
        $result = $service->validateForEnrollment(
            $data['student']->id,
            $data['periodoNuevo']->id,
            $data['empresa']->id,
            $data['sucursal']->id
        );

        $this->assertTrue($result['ok']);
        $this->assertFalse($result['solvente']);
        $this->assertSame(114.0, (float) $result['total_adeudado']);
    }

    public function test_duplicate_identity_is_blocked_only_within_the_same_school_period(): void
    {
        $data = $this->baseData();

        $duplicateStudent = Student::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'fecha_nacimiento' => now()->subYears(12)->toDateString(),
            'codigo' => 'STU00002',
            'documento_identidad' => 'V12345678',
            'grado' => '1',
            'seccion' => 'A',
            'nivel_educativo_id' => $data['nivel']->id,
            'turno_id' => $data['turno']->id,
            'school_periods_id' => $data['periodoNuevo']->id,
            'status' => true,
        ]);

        Matricula::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'estudiante_id' => $data['student']->id,
            'programa_id' => $data['programa']->id,
            'periodo_id' => $data['periodoNuevo']->id,
            'fecha_matricula' => now()->toDateString(),
            'estado' => 'activo',
            'costo' => 100,
            'cuota_inicial' => 20,
            'numero_cuotas' => 4,
        ]);

        $this->assertTrue(Matricula::hasDuplicateStudentEnrollment(
            $duplicateStudent,
            $data['periodoNuevo']->id
        ));
        $this->assertFalse(Matricula::hasDuplicateStudentEnrollment(
            $data['student'],
            $data['periodoAnterior']->id,
            $data['matriculaAnterior']->id
        ));
    }

    public function test_duplicate_student_enrollment_cannot_be_reactivated(): void
    {
        $data = $this->baseData();
        $data['student']->update(['school_periods_id' => $data['periodoNuevo']->id]);

        Matricula::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'estudiante_id' => $data['student']->id,
            'programa_id' => $data['programa']->id,
            'periodo_id' => $data['periodoNuevo']->id,
            'fecha_matricula' => now()->toDateString(),
            'estado' => 'activo',
            'costo' => 100,
            'cuota_inicial' => 0,
            'numero_cuotas' => 0,
        ]);
        $inactiveDuplicate = Matricula::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'estudiante_id' => $data['student']->id,
            'programa_id' => $data['programa']->id,
            'periodo_id' => $data['periodoNuevo']->id,
            'fecha_matricula' => now()->toDateString(),
            'estado' => 'inactivo',
            'costo' => 100,
            'cuota_inicial' => 0,
            'numero_cuotas' => 0,
        ]);

        Gate::define('edit matriculas', fn () => true);
        $this->actingAs($data['user']);

        (new MatriculasIndex())->toggleStatus($inactiveDuplicate->id);

        $this->assertSame('inactivo', $inactiveDuplicate->fresh()->estado);
        $this->assertSame(
            'No se puede activar la matrícula: el estudiante ya tiene una matrícula en este período escolar.',
            session('error')
        );
    }

    public function test_students_list_defaults_to_current_school_period_and_includes_current_enrollments(): void
    {
        $data = $this->baseData();
        $currentPeriodStudent = Student::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'nombres' => 'Maria',
            'apellidos' => 'Gomez',
            'fecha_nacimiento' => now()->subYears(10)->toDateString(),
            'codigo' => 'STU00003',
            'documento_identidad' => 'V-98765432',
            'grado' => '2',
            'seccion' => 'B',
            'nivel_educativo_id' => $data['nivel']->id,
            'turno_id' => $data['turno']->id,
            'school_periods_id' => $data['periodoNuevo']->id,
            'status' => true,
        ]);
        $currentEnrollmentStudent = Student::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'nombres' => 'Pedro',
            'apellidos' => 'Lopez',
            'fecha_nacimiento' => now()->subYears(11)->toDateString(),
            'codigo' => 'STU00004',
            'documento_identidad' => 'V-87654321',
            'grado' => '3',
            'seccion' => 'A',
            'nivel_educativo_id' => $data['nivel']->id,
            'turno_id' => $data['turno']->id,
            'school_periods_id' => $data['periodoAnterior']->id,
            'status' => true,
        ]);
        Matricula::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'estudiante_id' => $currentEnrollmentStudent->id,
            'programa_id' => $data['programa']->id,
            'periodo_id' => $data['periodoNuevo']->id,
            'fecha_matricula' => now()->toDateString(),
            'estado' => 'activo',
            'costo' => 100,
            'cuota_inicial' => 0,
            'numero_cuotas' => 0,
        ]);

        Gate::define('access students', fn () => true);
        $this->actingAs($data['user']);

        $component = new StudentsIndex();
        $component->mount();
        $view = $component->render();

        $this->assertSame($data['periodoNuevo']->id, $component->schoolPeriodId);
        $this->assertEqualsCanonicalizing(
            [$currentPeriodStudent->id, $currentEnrollmentStudent->id],
            $view->getData()['students']->getCollection()->modelKeys()
        );
        $this->assertNotContains($data['student']->id, $view->getData()['students']->getCollection()->modelKeys());
        $this->assertSame(
            $data['periodoNuevo']->name,
            $view->getData()['schoolPeriods']->firstWhere('id', $data['periodoNuevo']->id)->name
        );
    }

    public function test_students_pdf_export_downloads_with_duplicate_identities_grouped(): void
    {
        $data = $this->baseData();
        $data['student']->update(['school_periods_id' => $data['periodoNuevo']->id]);

        $duplicateStudent = Student::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'fecha_nacimiento' => now()->subYears(12)->toDateString(),
            'codigo' => 'STU00002',
            'documento_identidad' => 'V12345678',
            'grado' => '1',
            'seccion' => 'A',
            'nivel_educativo_id' => $data['nivel']->id,
            'turno_id' => $data['turno']->id,
            'school_periods_id' => $data['periodoNuevo']->id,
            'status' => true,
        ]);

        foreach ([$data['student'], $duplicateStudent] as $index => $student) {
            Matricula::create([
                'empresa_id' => $data['empresa']->id,
                'sucursal_id' => $data['sucursal']->id,
                'estudiante_id' => $student->id,
                'programa_id' => $data['programa']->id,
                'periodo_id' => $data['periodoNuevo']->id,
                'fecha_matricula' => now()->toDateString(),
                'estado' => 'activo',
                'costo' => $index === 0 ? 100 : 200,
                'cuota_inicial' => 0,
                'numero_cuotas' => 0,
            ]);
        }

        Gate::define('access students', fn () => true);
        Gate::define('export students', fn () => true);
        $this->actingAs($data['user']);

        $component = new StudentsIndex();
        $component->schoolPeriodId = $data['periodoNuevo']->id;
        $response = $component->exportPdf();

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_overdue_installment_adds_one_seven_dollar_fee_and_tracks_its_payment(): void
    {
        $data = $this->baseData();
        $schedule = PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 1,
            'monto' => 100,
            'monto_pagado' => 50,
            'fecha_vencimiento' => now()->subDays(10)->toDateString(),
            'estado' => 'vencido',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $this->assertSame(7.0, (float) $schedule->recargo_morosidad);
        $this->assertSame(57.0, (float) app(FinancialSolvencyValidationService::class)
            ->validateForEnrollment(
                $data['student']->id,
                $data['periodoNuevo']->id,
                $data['empresa']->id,
                $data['sucursal']->id
            )['total_adeudado']);

        $conceptoMensualidad = ConceptoPago::create([
            'nombre' => 'Mensualidad',
            'descripcion' => 'Cuota mensual',
            'activo' => true,
        ]);
        $conceptoRecargo = ConceptoPago::create([
            'nombre' => 'Recargo por Mora',
            'descripcion' => 'Recargo aplicado por pagos vencidos',
            'activo' => true,
        ]);
        $pagoPrincipal = Pago::create([
            'serie' => 'R001',
            'numero' => '00000002',
            'tipo_pago' => 'recibo',
            'fecha' => now()->toDateString(),
            'matricula_id' => $data['matriculaAnterior']->id,
            'user_id' => $data['user']->id,
            'subtotal' => 50,
            'descuento' => 0,
            'total' => 50,
            'metodo_pago' => 'transferencia',
            'estado' => 'aprobado',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);
        PagoDetalle::create([
            'pago_id' => $pagoPrincipal->id,
            'concepto_pago_id' => $conceptoMensualidad->id,
            'payment_schedule_id' => $schedule->id,
            'descripcion' => 'Cuota #1',
            'cantidad' => 1,
            'precio_unitario' => 50,
        ]);

        $pagoRecargo = Pago::create([
            'serie' => 'R001',
            'numero' => '00000003',
            'tipo_pago' => 'recibo',
            'fecha' => now()->toDateString(),
            'matricula_id' => $data['matriculaAnterior']->id,
            'user_id' => $data['user']->id,
            'subtotal' => 7,
            'descuento' => 0,
            'total' => 7,
            'metodo_pago' => 'transferencia',
            'estado' => 'aprobado',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);
        PagoDetalle::create([
            'pago_id' => $pagoRecargo->id,
            'concepto_pago_id' => $conceptoRecargo->id,
            'payment_schedule_id' => $schedule->id,
            'descripcion' => 'Recargo por mora - Cuota #1',
            'cantidad' => 1,
            'precio_unitario' => 7,
        ]);

        $schedule->syncPaidAmountFromPayments();
        $this->assertSame(50.0, (float) $schedule->fresh()->monto_pagado);
        $this->assertSame(7.0, (float) $schedule->fresh()->recargo_aplicado);
        $this->assertSame(0.0, (float) $schedule->fresh()->recargo_morosidad);
    }

    public function test_morosidad_report_includes_the_fixed_fee_in_due_totals(): void
    {
        $data = $this->baseData();
        PaymentSchedule::create([
            'matricula_id' => $data['matriculaAnterior']->id,
            'numero_cuota' => 1,
            'monto' => 100,
            'monto_pagado' => 50,
            'fecha_vencimiento' => now()->subDays(10)->toDateString(),
            'estado' => 'vencido',
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $matricula = Matricula::with([
            'estudiante',
            'programa.nivelEducativo',
            'turno',
            'cronogramaPagos',
        ])->findOrFail($data['matriculaAnterior']->id);
        $result = app(MorosidadCalculationService::class)
            ->calculateMorosidadData(collect([$matricula]))[0];

        $this->assertSame(107.0, (float) $result['costo_rango']);
        $this->assertSame(50.0, (float) $result['pagado_rango']);
        $this->assertSame(57.0, (float) $result['saldo_pendiente_rango']);
        $this->assertSame(57.0, (float) $result['monto_vencido']);
    }

    public function test_estudiante_con_pagos_pendientes_de_verificacion_no_puede_matricular(): void
    {
        $data = $this->baseData();

        $concepto = ConceptoPago::create([
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
            'nombre' => 'Biblioteca',
            'descripcion' => 'Biblioteca',
            'activo' => true,
        ]);

        $pago = Pago::create([
            'serie' => 'R001',
            'numero' => '00000001',
            'tipo_pago' => 'recibo',
            'fecha' => now()->toDateString(),
            'matricula_id' => $data['matriculaAnterior']->id,
            'user_id' => $data['user']->id,
            'subtotal' => 10,
            'descuento' => 0,
            'total' => 10,
            'metodo_pago' => 'transferencia',
            'referencia' => 'ABC',
            'estado' => 'pendiente',
            'observaciones' => null,
            'empresa_id' => $data['empresa']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        PagoDetalle::create([
            'pago_id' => $pago->id,
            'concepto_pago_id' => $concepto->id,
            'payment_schedule_id' => null,
            'descripcion' => 'Biblioteca',
            'cantidad' => 1,
            'precio_unitario' => 10,
        ]);

        $service = app(FinancialSolvencyValidationService::class);
        $result = $service->validateForEnrollment(
            $data['student']->id,
            $data['periodoNuevo']->id,
            $data['empresa']->id,
            $data['sucursal']->id
        );

        $this->assertTrue($result['ok']);
        $this->assertFalse($result['solvente']);
        $this->assertSame(10.0, (float) $result['total_adeudado']);
        $this->assertNotEmpty($result['detalles']);
    }
}


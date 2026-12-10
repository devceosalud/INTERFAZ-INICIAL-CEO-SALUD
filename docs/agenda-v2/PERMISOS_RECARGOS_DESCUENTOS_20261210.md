# Descuentos y recargos en citas existentes — 10/12/2026

Solicitud: habilitar COMERCIAL y ADMISION para aplicar descuentos y recargos en Agenda operativa.

## Alcance

- ADMINISTRADOR activo con el permiso económico mantiene sus operaciones existentes.
- COMERCIAL y ADMISION activos requieren acceso/lectura de Agenda y `appointment.pricing.adjust.edit`. Pueden aplicar, modificar o retirar descuentos ordinarios y recargos válidos del catálogo; no pueden modificar la tarifa contractual base (CONTRACT), corregir pagos anteriores (PAYMENT) ni recibir permisos de exoneración por este cambio.
- Se preservan las reglas de visibilidad de citas, revisión, motivo, confirmación, bloqueo financiero, vencimiento, concurrencia, idempotencia y auditoría. No se cambia el cálculo, el catálogo, la caja ni la autorización de cobros. El descuento total ordinario sigue bloqueado.
- La interfaz reutiliza «Modificar economía de la cita». El formulario de alta no se convierte en un editor directo de citas existentes. El servidor rechaza acciones no autorizadas incluso por API.
- La migración aditiva de datos asigna únicamente el permiso existente a los roles web COMERCIAL y ADMISION si ya existen; no crea roles ni modifica esquema. Una instalación que cree roles posteriormente debe asignarlo desde Roles. Puede revocarse desde Roles.

## Validación y publicación

Ejecutar `php artisan test --filter=AppointmentEconomicEditTest` y la suite financiera/Agenda en una BD ficticia, además de `node --test tests/JavaScript/appointment-economic-edit.test.js`. Verificar en navegador cada rol, descuentos y recargos sobre una cita de prueba, preservación de pagos, saldo y auditoría; probar revocación, tarifa base, pago histórico, médico y cita fuera de alcance. No se han ejecutado estas suites ni pruebas productivas desde el conector de GitHub.

Antes de publicar, cotejar el código productivo y su esquema con el SHA de la rama base (2bb58231, 28/10/2026), hacer respaldo y revisar permisos web actuales. En caso de autorización de publicación, aplicar únicamente la migración indicada mediante el procedimiento de despliegue controlado y verificar los grants. No ejecutar migraciones globales por esta entrega. Si no hay conciliación GitHub/Hostinger, no desplegar.

Rollback: revertir el commit de aplicación y recursos de forma coordinada. El backend anterior volverá a bloquear los roles no administrativos. No eliminar eventos, pagos o ajustes ya registrados. La migración no revoca grants al revertir, para conservar los grants previos; usar el respaldo de asignaciones para retirar solamente los introducidos por esta entrega si corresponde. No hacer rollback automático de los datos económicos.

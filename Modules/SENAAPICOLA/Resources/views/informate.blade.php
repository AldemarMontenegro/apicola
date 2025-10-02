@extends('senaapicola::layouts.masterusers')

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1587049352851-8d4e89133924?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
    <div class="container">
        <h1 class="hero-title">Infórmate sobre Apicultura</h1>
        <p class="hero-subtitle">Descubre el fascinante mundo de las abejas y la apicultura moderna</p>
    </div>
</section>

<!-- Introducción a la Apicultura -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-4">¿Qué es la Apicultura?</h2>
                <p class="lead">La apicultura es la ciencia y arte de criar y mantener abejas para obtener sus productos y servicios, siendo una actividad fundamental para la agricultura y el medio ambiente.</p>
            </div>
        </div>
    </div>
</section>

<!-- Beneficios de la Apicultura -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <h2 class="text-center section-title mb-5">Beneficios de la Apicultura</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-leaf fa-3x text-success"></i>
                    </div>
                    <h4>Polinización</h4>
                    <p>Las abejas son responsables de polinizar más del 80% de las plantas con flores, esencial para la producción de alimentos.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-honey-jar fa-3x text-warning"></i>
                    </div>
                    <h4>Productos Naturales</h4>
                    <p>Miel, polen, propóleos, jalea real y cera de abeja con propiedades medicinales y nutricionales únicas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-dollar-sign fa-3x text-primary"></i>
                    </div>
                    <h4>Ingresos Sostenibles</h4>
                    <p>Actividad económica rentable que puede generar ingresos estables para familias y comunidades rurales.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Productos de la Colmena -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center section-title mb-5">Productos de la Colmena</h2>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-warning">
                            <i class="fas fa-honey-jar me-2"></i>Miel
                        </h4>
                        <p class="card-text">El néctar procesado por las abejas, rico en azúcares naturales, vitaminas y minerales. Se usa como endulzante natural y tiene propiedades antibacterianas.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Endulzante natural</li>
                            <li><i class="fas fa-check text-success me-2"></i>Propiedades antibacterianas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Rica en antioxidantes</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-info">
                            <i class="fas fa-seedling me-2"></i>Polen
                        </h4>
                        <p class="card-text">Considerado un superalimento, el polen contiene proteínas, vitaminas, minerales y enzimas. Es un complemento nutricional excelente.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Alto contenido proteico</li>
                            <li><i class="fas fa-check text-success me-2"></i>Rico en vitaminas B</li>
                            <li><i class="fas fa-check text-success me-2"></i>Refuerza el sistema inmune</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-danger">
                            <i class="fas fa-shield-alt me-2"></i>Propóleos
                        </h4>
                        <p class="card-text">Resina natural que las abejas recolectan de los árboles. Tiene propiedades antibacterianas, antivirales y antiinflamatorias.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Antibacteriano natural</li>
                            <li><i class="fas fa-check text-success me-2"></i>Refuerza defensas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Cicatrizante</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-primary">
                            <i class="fas fa-crown me-2"></i>Jalea Real
                        </h4>
                        <p class="card-text">Alimento exclusivo de la reina, rico en proteínas, vitaminas y hormonas. Se usa como suplemento nutricional y energético.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Alto valor nutricional</li>
                            <li><i class="fas fa-check text-success me-2"></i>Energizante natural</li>
                            <li><i class="fas fa-check text-success me-2"></i>Anti-envejecimiento</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Técnicas Apícolas -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <h2 class="text-center section-title mb-5">Técnicas Apícolas Modernas</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-bee me-2 text-warning"></i>Manejo de Colmenas
                        </h5>
                        <p>Incluye la inspección regular, control de plagas, alimentación suplementaria y manejo de la población de abejas.</p>
                        <div class="alert alert-info">
                            <strong>Frecuencia:</strong> Inspecciones cada 7-10 días durante la temporada activa
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-thermometer-half me-2 text-danger"></i>Control de Temperatura
                        </h5>
                        <p>Las abejas mantienen la colmena a 35°C. Es crucial monitorear y controlar la temperatura para el desarrollo de las crías.</p>
                        <div class="alert alert-warning">
                            <strong>Rango óptimo:</strong> 32-37°C para el desarrollo de las crías
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-pills me-2 text-success"></i>Control Sanitario
                        </h5>
                        <p>Prevención y tratamiento de enfermedades como la varroasis, loque americana y europea, y otras patologías apícolas.</p>
                        <div class="alert alert-success">
                            <strong>Prevención:</strong> Inspecciones regulares y tratamientos preventivos
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-seedling me-2 text-primary"></i>Alimentación
                        </h5>
                        <p>Alimentación suplementaria con jarabe de azúcar o sustitutos de polen durante períodos de escasez de recursos.</p>
                        <div class="alert alert-primary">
                            <strong>Época:</strong> Otoño e invierno cuando hay escasez de flores
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Consejos Prácticos -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center section-title mb-5">Consejos Prácticos para Apicultores</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="consejosAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="fas fa-clock me-2"></i>¿Cuándo es el mejor momento para revisar las colmenas?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#consejosAccordion">
                            <div class="accordion-body">
                                El mejor momento es durante las horas más cálidas del día (10:00 AM - 4:00 PM) cuando las abejas están más activas y menos agresivas. Evita días lluviosos o muy fríos.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="fas fa-shield-alt me-2"></i>¿Cómo protegerme de las picaduras?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#consejosAccordion">
                            <div class="accordion-body">
                                Usa ropa de protección completa: traje apícola, guantes, botas y velo. Mantén movimientos suaves y evita usar perfumes o ropa de colores brillantes que puedan agitar a las abejas.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="fas fa-calendar-alt me-2"></i>¿Cuándo cosechar la miel?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#consejosAccordion">
                            <div class="accordion-body">
                                La miel está lista para cosechar cuando al menos el 80% de las celdas están operculadas (selladas con cera). Esto generalmente ocurre a finales de primavera o principios de verano.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Importancia Ecológica -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Importancia Ecológica de las Abejas</h2>
                <p class="lead">Las abejas son fundamentales para el equilibrio ecológico y la biodiversidad del planeta.</p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <i class="fas fa-leaf text-success me-3 fa-lg"></i>
                        <strong>Polinización:</strong> 75% de los cultivos alimentarios dependen de la polinización
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-seedling text-primary me-3 fa-lg"></i>
                        <strong>Biodiversidad:</strong> Mantienen la diversidad de plantas y ecosistemas
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-apple-alt text-danger me-3 fa-lg"></i>
                        <strong>Seguridad alimentaria:</strong> Garantizan la producción de frutas, verduras y semillas
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-tree text-success me-3 fa-lg"></i>
                        <strong>Conservación:</strong> Ayudan a mantener bosques y áreas naturales
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Abejas polinizando" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>
@endsection

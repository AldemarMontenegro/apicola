@extends('senaapicola::layouts.masterusers')

@section('styles')
<style>
    .map-container {
        transition: all 0.3s ease;
    }

    .map-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
    }

    @media (max-width: 768px) {
        .map-container {
            height: 400px !important;
        }

        .map-container iframe {
            height: 400px !important;
        }
    }

    @media (max-width: 576px) {
        .map-container {
            height: 350px !important;
        }

        .map-container iframe {
            height: 350px !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1587049352851-8d4e89133924?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
    <div class="container">
        <h1 class="hero-title">Conócenos</h1>
        <p class="hero-subtitle">Descubre el SENA y nuestro Centro Agroindustrial La Angostura</p>
    </div>
</section>

<!-- Información del SENA -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">¿Qué es el SENA?</h2>
                <p class="lead">El Servicio Nacional de Aprendizaje (SENA) es una institución pública colombiana que se encarga de cumplir la función que le corresponde al Estado de invertir en el desarrollo social y técnico de los trabajadores colombianos.</p>
                <p>Ofrecemos formación gratuita a millones de colombianos que se benefician con programas técnicos, tecnológicos y complementarios que enfocados en el desarrollo económico, tecnológico y social del país.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-users fa-3x text-primary mb-2"></i>
                            <h4 class="text-primary">Millones de Estudiantes</h4>
                            <p>Formamos a colombianos de todas las regiones</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-graduation-cap fa-3x text-success mb-2"></i>
                            <h4 class="text-success">Formación Gratuita</h4>
                            <p>Educación de calidad sin costo para los estudiantes</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://scontent.feoh2-1.fna.fbcdn.net/v/t39.30808-6/486261116_2074906586339408_8280021072622806899_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=107&ccb=1-7&_nc_sid=86c6b0&_nc_ohc=mIFM1sEYaGAQ7kNvwHL7ZUu&_nc_oc=Adm2KnEDVxIXCRiTNDKwioa0v0ff3FfliCWON1NTf2MRjOKRP3eUKVoXR5H5HbGNAkg&_nc_zt=23&_nc_ht=scontent.feoh2-1.fna&_nc_gid=rLank-AnWT9x6DshTOGfQQ&oh=00_AfVscgKygFZ9SroRLN6LSnQELtl-7Kr4-FcMkmwe1Zu9tA&oe=68B38011 " alt="Centro Agroindustrial La Angostura" class="img-fluid rounded shadow content-image" style="height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Misión y Visión -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-bullseye fa-4x text-primary"></i>
                        </div>
                        <h3 class="card-title">Misión</h3>
                        <p class="card-text">El SENA está encargado de cumplir la función que le corresponde al Estado de invertir en el desarrollo social y técnico de los trabajadores colombianos, ofreciendo y ejecutando la formación profesional integral, para la incorporación y el desarrollo de las personas en actividades productivas que contribuyan al desarrollo social, económico y tecnológico del país.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-eye fa-4x text-success"></i>
                        </div>
                        <h3 class="card-title">Visión</h3>
                        <p class="card-text">En el 2025, el SENA será una Entidad de clase mundial en formación profesional y en el uso y apropiación de tecnología e innovación al servicio de personas y empresas, que contribuya a la competitividad de Colombia a través de:</p>
                        <ul class="list-unstyled text-start">
                            <li><i class="fas fa-check text-success me-2"></i>Formación profesional integral</li>
                            <li><i class="fas fa-check text-success me-2"></i>Innovación y desarrollo tecnológico</li>
                            <li><i class="fas fa-check text-success me-2"></i>Empleabilidad y emprendimiento</li>
                            <li><i class="fas fa-check text-success me-2"></i>Internacionalización</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Centro Agroindustrial La Angostura -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-4">Centro Agroindustrial La Angostura</h2>
                <p class="lead">Ubicado en el corazón del Huila, nuestro centro se especializa en formación agroindustrial y apícola</p>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="card-title text-primary">
                            <i class="fas fa-map-marker-alt me-2"></i>Ubicación
                        </h4>
                        <p><strong>Municipio:</strong> Campoalegre</p>
                        <p><strong>Departamento:</strong> Huila</p>
                        <p><strong>País:</strong> Colombia</p>
                        <p><strong>Región:</strong> Andina</p>

                        <h5 class="mt-4 text-success">Características del Centro</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Especialización en Agroindustria</li>
                            <li><i class="fas fa-check text-success me-2"></i>Variedad de Programas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Laboratorios especializados</li>
                            <li><i class="fas fa-check text-success me-2"></i>Granjas experimentales</li>
                            <li><i class="fas fa-check text-success me-2"></i>Docentes expertos</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="card-title text-success">
                            <i class="fas fa-bee me-2"></i>Programas Del Centro Agroindustrial La Angostura
                        </h4>
                        <p>Nuestro centro ofrece formación especializada en apicultura:</p>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Técnicos</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Técnico en Agrotrónica</li>
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Técnico en Producción Acuícola</li>
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Técnico en Alistamiento de Laboratorios de Microbiología y Biotecnología</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Tecnólogos</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Tecnólogo en Analisis y Desarrollo de Software</li>
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Tecnólogo en Procesamiento de Alimentos</li>
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Tecnólogo en Desarrollo y Procesos de Mercadeo</li>
                                    <li><i class="fas fa-graduation-cap text-warning me-2"></i>Tecnólogo en Producción Ganadera</li>
                                </ul>
                            </div>
                        </div>

                        <h5 class="mt-4 text-info">Instalaciones</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-warehouse text-info me-2"></i>Apiarios</li>
                            <li><i class="fas fa-flask text-info me-2"></i>Unidades Agricolas</li>
                            <li><i class="fas fa-industry text-info me-2"></i>Planta procesadora</li>
                            <li><i class="fas fa-chalkboard-teacher text-info me-2"></i>Aulas especializadas</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mapa Interactivo -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-4">Ubicación del Centro</h2>
                <p class="lead mb-5">Encuentra nuestro centro en Campoalegre, Huila, Colombia</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow">
                    <div class="card-body p-0">
                        <!-- Mapa de Google Maps -->
                        <div class="map-container" style="height: 600px; width: 100%; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15942.645979910585!2d-75.37827014923094!3d2.6156502566305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3b3f4bfd7a03c1%3A0x10219142a7347b2!2sSENA%20%22La%20Angostura%22!5e0!3m2!1ses-419!2sco!4v1755781066475!5m2!1ses-419!2sco"
                                width="100%"
                                height="600"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        <!-- Información de contacto -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-primary">
                                        <i class="fas fa-map-marker-alt me-2"></i>Dirección
                                    </h5>
                                    <p>Vereda La Angostura<br>
                                        Campoalegre, Huila<br>
                                        Colombia</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-primary">
                                        <i class="fas fa-phone me-2"></i>Contacto
                                    </h5>
                                    <p>Tel: +57 8 123 4567<br>
                                        Email: laangostura@sena.edu.co<br>
                                        Horario: Lunes a Viernes 7:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Información del Huila -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-4">El Huila: Tierra de Oportunidades</h2>
                <p class="lead">Conoce el departamento donde se encuentra nuestro centro</p>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-mountain fa-3x text-success"></i>
                        </div>
                        <h5>Geografía</h5>
                        <p>El Huila se caracteriza por su diversidad geográfica: desde las altas montañas de la Cordillera Central hasta las llanuras del Magdalena.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-seedling fa-3x text-primary"></i>
                        </div>
                        <h5>Agricultura</h5>
                        <p>Región agrícola por excelencia, conocida por el cultivo de café, arroz, maíz, frutas y la producción apícola.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-warning"></i>
                        </div>
                        <h5>Cultura</h5>
                        <p>Rica tradición cultural con el Festival Folclórico y Reinado Nacional del Bambuco, declarado Patrimonio Cultural de la Nación.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Campoalegre -->
<section class="py-5" style="background-color: #FFF9E6;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Campoalegre</h2>
                <p class="lead">Municipio del Huila donde se encuentra nuestro centro</p>
                <p>Campoalegre es un municipio colombiano ubicado en el departamento del Huila. Se encuentra a 18 km de la capital departamental, Neiva, y es conocido por su actividad agrícola y ganadera.</p>

                <h5 class="text-primary mt-4">Características Principales</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-thermometer-half text-info me-2"></i><strong>Clima:</strong> Cálido, temperatura promedio de 28°C</li>
                    <li><i class="fas fa-mountain text-success me-2"></i><strong>Altitud:</strong> 400 metros sobre el nivel del mar</li>
                    <li><i class="fas fa-users text-primary me-2"></i><strong>Población:</strong> Aproximadamente 30,000 habitantes</li>
                    <li><i class="fas fa-road text-warning me-2"></i><strong>Distancia a Neiva:</strong> 18 km</li>
                </ul>

                <h5 class="text-success mt-4">Actividades Económicas</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-coffee text-success me-2"></i>Cultivo de café</li>
                    <li><i class="fas fa-seedling text-primary me-2"></i>Agricultura diversificada</li>
                    <li><i class="fas fa-bee text-warning me-2"></i>Apicultura</li>
                    <li><i class="fas fa-industry text-info me-2"></i>Agroindustria</li>
                </ul>
            </div>
                         <div class="col-lg-6">
                 <img src="https://files.alerta.rcnradio.com/alerta_tolima_prod/public/styles/article_desktop/public/2023-08/campoalegre_fiestas_arroz_0.jpg?t6goE6m5o1cqS93NrdiG6uDPSbUcn5So&itok=QF9213Ux" alt="Campoalegre Huila" class="img-fluid rounded shadow content-image" style="height: 400px; width: 100%; object-fit: cover;">
             </div>
        </div>
    </div>
</section>

@endsection
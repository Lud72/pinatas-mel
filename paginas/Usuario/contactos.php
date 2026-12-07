<?php 
include __DIR__ . '/../../plantilla/header-publico.php'; 
?>

<div class="container my-5">

    <div class="row text-center mb-5 g-4">

        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <img src="<?= BASE_URL ?>/imagenes/stich.png" alt="Stitch" class="img-fluid" style="max-height:200px;">
        </div>

        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="card border-0 rounded-4 p-4 w-100" style="border: 2px solid #8fb8a8 !important; max-width:280px; min-height:250px;">
                <img src="<?= BASE_URL ?>/imagenes/ubicacion.png" alt="Ubicación"
                     class="mx-auto mb-3" style="width:70px;height:auto;">
                <p class="mb-0 small">
                    Av. San Jonathan<br>
                    Fraccionamiento H2O, Col. Morelos<br>
                    C.P. 50120<br>
                    Toluca, Estado de México.
                </p>
            </div>
        </div>

        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="card border-0 rounded-4 p-4 w-100" style="border: 2px solid #8fb8a8 !important; max-width:280px; min-height:250px;">
                <img src="<?= BASE_URL ?>/imagenes/whatsapp.png" alt="Teléfono"
                     class="mx-auto mb-3" style="width:70px;height:auto;">
                <p class="mb-0 small">
                    Número de teléfono<br>
                    <strong>729 120 6121</strong>
                </p>
            </div>
        </div>

        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <img src="<?= BASE_URL ?>/imagenes/alicia.png" alt="Alicia" class="img-fluid" style="max-height:200px;">
        </div>
    </div>

    <div class="text-center mb-5 p-3 rounded-3" style="background-color:#d8b06a;">
        <h4 class="m-0 fw-bold">Horario de atención</h4>
        <p class="m-0">Lunes a Sábado de 9:00 a.m. a 6:00 p.m.</p>
    </div>

</div>

<?php include __DIR__ . '/../../plantilla/footer.php'; ?>
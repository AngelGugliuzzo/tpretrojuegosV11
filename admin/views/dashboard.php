<!--<div class="d-flex justify-content-center p-5">
    <div>
       <h1 class="text-center mb-5 fw-bold"><u>PANEL DE CONTROL DE RETROJUEGOS</u></h1>
    </div>-->

<div class="d-flex justify-content-center p-5">
    <div>

        <div >
            <?= (new Alerta())->get_alertas(); ?>
        </div>
        <h1 class="text-center mb-5 fw-bold">PANEL DE CONTROL DE RETROJUEGOS</h1>
    <!--    <h2>Bienvenido Administrador <?= $userData['username'] ?></h2>-->  
<!--para que se vea el login hay que  descomentar el h2, y en el index, descomentar e Admin $userData-->   

    </div>

</div>





</div>
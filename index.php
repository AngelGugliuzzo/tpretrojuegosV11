<?php

  require_once "functions/autoload.php";
 // $personajes  = personajes($conn);
?>



<?php require "partials/header.php" ?>



    <main class="container">
        <?php
        require ("views/$vista.php")  ? "views/$vista.php" : "views/404.php";
        ?>
    </main>

    <footer class="bg-primary">
        <p class="text-light text-center p-4">Todos los derechos reservados - 2025 - </p>
    </footer>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
 <!--https://github.com/AngelGugliuzzo/tpretrojuegos7.git-->
</html>
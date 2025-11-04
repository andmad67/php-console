<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <nav class="navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">PHP Console</a>
    </nav>
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
            <h1 class="display-4">PHP Console</h1>
            <p class="lead">This is a Console</p>
        </div>
    </div>
    <div class="container">

        <div class="row">
                <div class="col-12">
                    <div class="p-3 m-2 bg-primary text-white">
                        <h4>Clase 20: Condicional IF</h4>
                        <?php
                            $name = "Maxi";
                            $year = 1990;

                            if ($year > 1950 && $year < 2019){
                                echo "estas viviendo en esta epoca"."<br>";
                            }
                            if ($name == "Max" && $year == 1990){
                                echo "Eres el indicado";
                            }else if ($name == "Maxi" && $year < 2019){
                                echo "Podrias ser el indicado";
                                 }else{
                                    echo "No eres el indicado";
                            }
                       
                        ?>
                    </div>
                </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="p-3 m-2 bg-info text-white">
                    <h4>Clase 19: Operadores aritmetricos y de incremento</h4>
                    <?php
                        $num1=1;
                        $num2=1;
                        $num1++;
                       // $num2--;

                        echo "El resultado de la suma es: ". ($num1 + $num2)."<br>";
                        echo "El resultado de la resta es: ". ($num1 - $num2)."<br>";
                        echo "El resultado de la multiplicacion es: ". ($num1 * $num2)."<br>";
                        echo "El resultado de la division es: ". ($num1 / $num2)."<br>";
                        echo "El resultado de la modulo es: ". ($num1 % $num2)."<br>";
                       
                    ?>
                </div>
            </div>
        </div> 

        <div class="row">
            <div class="col-12">
                <div class="p-3 m-2 bg-primary text-white">
                    <h4>Clase 18: Variables y tipos de datos</h4>
                    <?php
                        $name = "Max";
                        $isOld = true;
                        $year = 1990;
                        $kms = 54.4;
                        echo "Hola ".$name. " naciste en el año ".$year." y estas a ".$kms." kilometros"."<br>";
                        echo "La variable es de tipo: ".gettype($name);
                    ?>
                </div>
          </div> 
        </div>  
        
        
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G
</body>
</html>
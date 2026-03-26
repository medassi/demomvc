<html>

<head>
    <title>PHP Test</title>
</head>

<body>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    use controllers\ControllerEtudiant;
    function loadClasses($classe)
    {
        $cls = str_replace('\\', DIRECTORY_SEPARATOR, $classe);
        include $cls . '.php';
    }
    spl_autoload_register('loadClasses');

    $uc = $_GET['uc'] ?? 'etudiant';
    $action = $_GET['action'] ?? 'list';
    switch ($uc) {
        case "etudiant":
            $c = new ControllerEtudiant($action);
            break;
        default:
            echo "erreur de action";

    }





    ?>
</body>

</html>
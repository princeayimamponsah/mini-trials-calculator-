<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars( $_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="number" name="num1" placeholder="Number 1"><br>
        <select name="operator" id="operator">
            <option value="add">+</option>
            <option value="add">-</option>
            <option value="add">*</option>
            <option value="add">/</option>
            
           
        </select><br>
        <input type="number" name="num2" placeholder="Number 2"><br>
        <button>Calculate</button><br>

    </form>
</body>
</html>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $num1 = filter_input(INPUT_POST, "num1", FILTER_SANITIZE_NUMBER_FLOAT);
    $num2 = filter_input(INPUT_POST, "num2", FILTER_SANITIZE_NUMBER_FLOAT);
  
    $operator = htmlspecialchars($_POST["operator"]);

    // ERROR HANDELERS 
$errors = false;

    if (empty($num1) || empty($num2) || empty($operator))
        {


        echo"<p class='calc-error'>Fill in all fields!!!</p> ";
        $errors = true;
    }
    
    
    }  
    if(!is_numeric($num1) || !is_numeric($num2) ){
        echo"<p class='calc-error'>Fill in all fields!!!</p> ";
        $errors = true;

    } 

    // Calculate numbers if there are no 
    if(!$errors){
        switch($operator){
            case "add":
                $value = $num1 + $num2;
                break;
        
            case "subtract":
                $value = $num1 - $num2;
                break;
        
            case "multiply":
                $value = $num1 * $num2;
                break;
      
            case "divide":
                $value = $num1 / $num2;
                break;

                default:
                echo "<p class='calc-error'>Something went wrong</p>";

                
        }

 echo "<p 'class=calc-result'>Result = " . $value . "</p>";
       
    }
 

?>


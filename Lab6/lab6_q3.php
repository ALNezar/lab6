<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .result {
            background-color: #e7f3fe;
            border-left: 6px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
            width: 50%;
        }
    </style>
</head>
<body>
    <h2>Rectangle Area Calculator</h2>
    
    <?php
    function calculateArea($width, $height) {
        return $width * $height;
    }
    
    $width = 4;
    $height = 2;
    
    // Call the function
    $area = calculateArea($width, $height);
    ?>
    
    <div class="result">
        <h3>Calculation Result:</h3>
        <p>The area of a rectangle with a width of <?php echo $width; ?> and height of <?php echo $height; ?> is <?php echo $area; ?></p>
    </div>
    
    <?php
    $width2 = 7.5;
    $height2 = 3.2;
    $area2 = calculateArea($width2, $height2);
    ?>
    
    <div class="result">
        <h3>Another Example:</h3>
        <p>The area of a rectangle with a width of <?php echo $width2; ?> and height of <?php echo $height2; ?> is <?php echo $area2; ?></p>
    </div>
</body>
</html>
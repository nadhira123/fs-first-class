<?php
/*
Full Stack Web Development
Nadhira Binti Mohd Najib

Activity : My First PHP Project

*/

// This line prints a message to the browser
 echo "Hello World";

 $nama = "Nadhira";
 $umur = 19;
 $berat = 17;
 $isStudent = true;

# You can also include HTML tags inside echo
 echo "<h1>Welcome to Full Stack Web Development Class</h1>";
 echo "<br>";
 echo "<h2>Selamat Datang $nama</h2>";

 echo "<hr>";

 //Display Output
 echo $umur . "<br>";
 echo $berat . "<br>";
 echo $isStudent . "<br>";

 echo "Name $nama" . "<br>";

 echo "<hr>";
 echo "<h3>Variable vs Constant</h3>";

 // 1. Defining a constant 
 define("TAX_RATE", 0.06); // 6% Sales Tax

 // 2. Declaring variables
 $itemName = "Laptop";
 $price = 2500;

 //calculation
 $totalTax = $price * TAX_RATE;
 $totalPrice = $price + $totalTax;

 // 4. output
 echo "Item: " . $itemName . "<br>";
 echo "Base Price: RM " . $price . "<br>";
 echo "Total with Tax: RM " . $totalPrice . "<br>";
 
 echo "<hr>";

 //Defining constant
 define("SITE_URL","https://pkt.mypolycc.edu.my");

 //Using constant
 echo 'Thank you for visiting '. SITE_URL . "<br>";
 ?>





 
 
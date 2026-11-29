<?php
include_once("ktl.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["english_word"]) && !empty($_POST["uzbek_word"])) {
    $english = htmlspecialchars($_POST['english_word'], ENT_QUOTES);
    $english = kirillToLotin($english);
    $uzbek = htmlspecialchars($_POST['uzbek_word'], ENT_QUOTES);
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES);
    $level = htmlspecialchars($_POST['level'], ENT_QUOTES);
    $word_type = htmlspecialchars($_POST['word_type'], ENT_QUOTES);
    $word_color = htmlspecialchars($_POST['word_color'], ENT_QUOTES);
    $remember_level = htmlspecialchars($_POST['remember_level'], ENT_QUOTES);
    $learn_date = htmlspecialchars($_POST['learn_date'], ENT_QUOTES);
    $example = htmlspecialchars($_POST['example'], ENT_QUOTES);

    echo "Kiritilgan inglizcha so'z: <b>" . $english . "</b><br>";
    echo "O'zbekcha tarjimasi: <b>" . $uzbek . "</b><br>";
    echo "Kategoriyasi: " . $category . "<br>";
    echo "Qiyinlik darajasi: " . $level . "<br>";
    echo "So'z turi: " . $word_type . "<br>";
    echo "Tuzilgan misol: " . $example . "<br>";
    echo "O'rganilgan sana: " . $learn_date . "<br>";
    
    echo "<br><a href='index.php'>Orqaga qaytish</a>";

} else {
    echo "Forma metodi post emas yoki majburiy maydonlar to'ldirilmagan!";
    include_once("index.php");
}


?>
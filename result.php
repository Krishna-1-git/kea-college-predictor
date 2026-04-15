<?php

$rank = $_POST['rank'];
$branch = $_POST['branch'];

$xml = simplexml_load_file("data.xml");

echo "<h2>Eligible Colleges</h2>";

foreach ($xml->college as $college) {

    if ($college->branch == $branch && $rank <= $college->cutoff) {
        echo "<p>" . $college->name . "</p>";
    }

}

?>
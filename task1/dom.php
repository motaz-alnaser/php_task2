<?php 
$dom = new DOMDocument();
$dom-> loadHTML("<html><body><ul><li>jihad</li><li>ahmad</li></ul></body></html>");
$paragraphs = $dom ->getElementsByTagName("li");
foreach ($paragraphs as $il)
{
    echo $il -> nodeValue ;
}
?>
<?php
$dom = new DOMDocument();
$dom->loadHTML("<html><body></body></html>");
$newHeding = $dom->createElement("h2", "this is a new heading");
$dom -> getElementsByTagName("body")[0]-> appendChild($newHeding);
echo  $dom ->saveHTML();
?>

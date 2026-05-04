<?php
require("header.php"); 
require('fonctions.php'); 

if ( isset($_GET['id']) AND !empty($_GET['id'])){
    $id = $_GET['id'];
    $detail = detailActeur($id); 
}

?>

<div class="container">
       
     <div class="row row-cols-1 row-cols-sm-2 g-4">
     
        <div class="col">
            </div>
             <div class="col">
                 <p><?= $result['cast']; ?></p>    
            </div>
          
             
           
  </div>
 
</div>

<?php require("footer.php"); ?>
<?php
$files = glob('../ganbun/*.png');
$files = array_map(function($n) {return basename($n, '.png'); }, $files);
$jsonData = json_encode($files);
?>
<div id="all"></div>
<img src="">
<script>
function random_png() {
    if (arr.length == 0) {  //了矣，無通選矣
        alert("了矣");      //show.innerHTML = "END";
    }
    else {
       console.log(arr.length, ' ');
       let sel = Math.floor(Math.random() * arr.length);
       fetch(arr[sel]).then(response=> response.text())
	       .then(data => { img = data;
	            })
	   .catch(err=>console.log(err.message)); //arr 是
       arr.splice(sel, 1); // alert("ok");
       console.log(sel);
    }
}

document.body.onclick = function() {
    random_png();
};

let img = new Image();
let div = document.getElementById('all');

let arr = <?php echo $jsonData; ?>; 

</script>


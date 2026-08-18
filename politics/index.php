<?php
$files = glob('*.png');
$files = array_map(function($n) {return basename($n, '.png'); }, $files);
$jsonData = json_encode($files);
?>
<div id="all"></div>
<img id='pngid' src="../ganbun/新台羅名片.png" style="text-align:center; width: 100%;">
<script>
function random_png() {
    if (arr.length == 0) {  //了矣，無通選矣
        alert("了矣");      //show.innerHTML = "END";
    }
    else {
       let sel = Math.floor(Math.random() * arr.length);
       /*fetch(arr[sel]+'.png').then(response=> response.text())
	       .then(data => { img = data;
                   document.getElementById('pngid').src = img;
	            })
			    .catch(err=>console.log(err.message)); //arr 是*/
       console.log(arr[sel]);
       document.getElementById('pngid').src = arr[sel]+'.png';
       arr.splice(sel, 1); // alert("ok");
    }
}

document.body.onclick = function() {
    random_png();
};

let img = new Image();
let div = document.getElementById('all');

let arr = <?php echo $jsonData; ?>; 

</script>


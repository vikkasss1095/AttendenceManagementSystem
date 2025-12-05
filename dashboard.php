<?php
include './Database/Controler.php';
include 'role.php';
?>

<h2 style="color:#f87171; text-align:center; font-weight:600; margin-bottom:20px;">
    Welcome To <span style="color:#93c5fd;">School Of Computer Science & IT</span>
</h2>

<!-- Slider Container -->
<div class="slider-container" style="max-width:900px; margin:0 auto; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(0,0,0,0.6); border:2px solid rgba(255,255,255,0.1);">
    <img id="slide" src="img/s1.jpg" alt="slider image" style="width:100%; border-radius:20px;">
</div>

<style>
    #slide { animation: zoomSlide 10s infinite alternate ease-in-out; }
    @keyframes zoomSlide { 0% {transform:scale(1); filter:brightness(1);} 100% {transform:scale(1.1); filter:brightness(1.3);} }

    /* Responsive */
    @media (max-width:768px){ #slide{ height:auto; } }
</style>

<script>
let i=0;
const images=["img/s1.jpg","img/s2.jpg","img/s3.jpg","img/s4.jpg","img/s5.jpg"];
function slideShow(){
    document.getElementById("slide").src=images[i];
    i=(i+1)%images.length;
    setTimeout(slideShow,3000);
}
window.onload=slideShow;
</script>

<?php include 'footer.php'; ?>

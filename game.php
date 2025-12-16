<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: /login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>Shooting Game</title>
<style>
body{
    margin:0;
    overflow:hidden;
    background:#000;color:#fff;
    font-family:Arial,sans-serif;
    text-align:center;
}
canvas{
    background:linear-gradient(#020024,#090979,#000);
    display:none;
    margin:auto;
    height:100vh;
    width:auto;
}
.screen{
    position:absolute;
    top:50%;left:50%;
    transform:translate(-50%,-50%);
    display:none;
    text-align:center;
}
.btn{
    padding:12px 25px;
    background:#fff;
    color:#000;cursor:pointer;
    border-radius:6px;
    margin-top:15px;
    font-weight:bold;
}
#pauseText{
    position:absolute;
    top:20px;left:50%;
    transform:translateX(-50%);display:none;
    font-size:24px;
    color:yellow;
}
.userHud{
    position:absolute;
    top:10px;right:10px;
    font-size:14px;background:rgba(0,0,0,0.6);
    padding:6px 10px;
    border-radius:6px;z-index:10;
    }
</style>
</head>
<body>

<div class="userHud">
USER: <?php echo htmlspecialchars($_SESSION['user_name'],ENT_QUOTES,'UTF-8'); ?>
</div>

<div id="pauseText">PAUSED</div>
<canvas id="gameCanvas" width="400" height="600"></canvas>

<div id="titleScreen" class="screen">
<h1>SHOOTING GAME</h1>
<div class="btn" onclick="showHowToPlay()">START</div>
<div class="btn" onclick="location.href='/login/mypage.php'">マイページ</div>
</div>

<div id="howToScreen" class="screen">
<h1>操作説明</h1>
<p>← → ：移動</p>
<p>Space ：攻撃</p>
<p>P ：一時停止</p>
<p>Esc ：タイトルへ戻る</p>
<div class="btn" onclick="startGame()">OK</div>
</div>

<div id="gameOverScreen" class="screen">
<h1>GAME OVER</h1>
<p id="scoreText"></p>
<div class="btn" onclick="restartGame()">RESTART</div>
<div class="btn" onclick="backHome()">HOME</div>
</div>

<script>
const titleScreen=document.getElementById("titleScreen");
const howToScreen=document.getElementById("howToScreen");
const gameCanvas=document.getElementById("gameCanvas");
const gameOverScreen=document.getElementById("gameOverScreen");
const scoreText=document.getElementById("scoreText");
const pauseText=document.getElementById("pauseText");

const ctx=gameCanvas.getContext("2d");

let player,bullets,enemies;
let running=false,paused=false,score=0;
let keys={},lastShotTime=0;
const shotCooldown=200;

window.onload=()=>titleScreen.style.display="block";

function showHowToPlay(){
titleScreen.style.display="none";
howToScreen.style.display="block";
}

window.addEventListener("keydown",e=>{
keys[e.code]=true;
if(e.code==="KeyP"&&running)togglePause();
if(e.code==="Escape")backToTitle();
});
window.addEventListener("keyup",e=>keys[e.code]=false);

function togglePause(){
paused=!paused;
pauseText.style.display=paused?"block":"none";
}

function enemySpeed(){
return 2 + Math.floor(score / 150);
}
function enemyCount(){
return 5 + Math.floor(score / 100);
}

function startGame(){
howToScreen.style.display="none";
gameCanvas.style.display="block";
player={x:180,y:550,w:40,h:20};
bullets=[];enemies=[];score=0;
running=true;paused=false;
pauseText.style.display="none";
spawnEnemies();
requestAnimationFrame(update);
}

function restartGame(){
gameOverScreen.style.display="none";
startGame();
}

function spawnEnemies(){
enemies=[];
for(let i=0;i<enemyCount();i++){
enemies.push({
x:Math.random()*360,
y:Math.random()*200,
w:40,h:20,
speed:enemySpeed(),
dx:Math.random()<0.5?-1:1
});
}
}

function update(t){
if(!running)return;
if(paused)return requestAnimationFrame(update);

ctx.clearRect(0,0,400,600);

if(keys["ArrowLeft"])player.x-=5;
if(keys["ArrowRight"])player.x+=5;
player.x=Math.max(0,Math.min(360,player.x));

if(keys["Space"]&&t-lastShotTime>shotCooldown){
bullets.push({x:player.x+18,y:player.y,w:4,h:10});
lastShotTime=t;
}

bullets.forEach(b=>b.y-=7);
bullets=bullets.filter(b=>b.y>-20);

enemies.forEach(e=>{
e.y+=e.speed;
e.x+=e.dx*1.5;
if(e.x<0||e.x>360)e.dx*=-1;
if(e.y>600){
e.y=-20;
e.x=Math.random()*360;
}
});

bullets.forEach((b,bi)=>{
enemies.forEach((e,ei)=>{
if(b.x<e.x+e.w&&b.x+b.w>e.x&&b.y<e.y+e.h&&b.y+b.h>e.y){
bullets.splice(bi,1);
enemies.splice(ei,1);
score+=10;
enemies.push({
x:Math.random()*360,
y:-20,w:40,h:20,
speed:enemySpeed(),
dx:Math.random()<0.5?-1:1
});
}
});
});

enemies.forEach(e=>{
if(player.x<e.x+e.w&&player.x+player.w>e.x&&player.y<e.y+e.h&&player.y+player.h>e.y){
gameOver();
}
});

ctx.fillStyle="cyan";
ctx.fillRect(player.x,player.y,player.w,player.h);
ctx.fillStyle="yellow";
bullets.forEach(b=>ctx.fillRect(b.x,b.y,b.w,b.h));
ctx.fillStyle="red";
enemies.forEach(e=>ctx.fillRect(e.x,e.y,e.w,e.h));

ctx.fillStyle="#fff";
ctx.fillText("Score: "+score,10,25);

requestAnimationFrame(update);
}

function gameOver(){
running=false;
fetch("score.php",{method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:"score="+score});
scoreText.textContent="Score: "+score;
gameOverScreen.style.display="block";
}

function backHome(){location.reload();}

function backToTitle(){
if(!running)return;
running=false;
bullets=[];enemies=[];
ctx.clearRect(0,0,400,600);
gameCanvas.style.display="none";
pauseText.style.display="none";
titleScreen.style.display="block";
}
</script>
</body>
</html>

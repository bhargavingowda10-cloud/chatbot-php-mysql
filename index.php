<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Chatbot</title>
<style>
body{font-family:Arial;background:#f0f2f5;display:flex;justify-content:center}
.box{width:400px;background:white;margin-top:30px;border-radius:10px;padding:20px;box-shadow:0 0 10px #ccc}
.msg{padding:10px;margin:5px;border-radius:10px}
.user{background:#0084ff;color:white;text-align:right}
.bot{background:#eee}
input{width:75%;padding:10px}
button{padding:10px;background:#0084ff;color:white;border:none}
</style>
</head>
<body>
<div class="box">
<h2>🤖 PHP Chatbot</h2>
<div id="chat"></div>
<br>
<input id="input" placeholder="Type here...">
<button onclick="send()">Send</button>
</div>
<script>
function send(){
 let msg=document.getElementById('input').value;
 document.getElementById('chat').innerHTML+=`<div class="msg user">${msg}</div>`;
 fetch('chat.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'msg='+msg})
 .then(r=>r.text()).then(d=>{
   document.getElementById('chat').innerHTML+=`<div class="msg bot">${d}</div>`;
 });
 document.getElementById('input').value='';
}
</script>
</body>
</html>

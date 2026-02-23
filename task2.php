<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>To-Do List — Muhammad Umair</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
  --navy-900:#031726;
  --navy-700:#0b3556;
  --gold-500:#D4AF37;
  --gold-600:#b6902e;
  --muted:#8a97a3;
  --radius:12px;
  --shadow:0 10px 30px rgba(2,18,35,0.24);
}

body{
font-family:Poppins;
background:linear-gradient(180deg,#f6f8fb,#fbfdff);
color:#0d2333;
}

.topbar{
background:linear-gradient(90deg,var(--navy-900),var(--navy-700));
color:white;
padding:15px;
text-align:center;
box-shadow:var(--shadow);
}

.hero{
max-width:1100px;
margin:-30px auto 25px;
padding:30px;
background:linear-gradient(180deg,#031726,#0b3556);
color:white;
border-radius:16px;
box-shadow:var(--shadow);
text-align:center;
}

.btn-gold{
background:linear-gradient(90deg,var(--gold-500),var(--gold-600));
border:none;
font-weight:700;
}

.card-box{
background:white;
padding:25px;
border-radius:var(--radius);
box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.task{
display:flex;
justify-content:space-between;
align-items:center;
background:#f7f9fc;
padding:12px 15px;
margin-bottom:10px;
border-radius:10px;
}

.task.completed{
text-decoration:line-through;
opacity:0.6;
}

footer{
background:linear-gradient(90deg,var(--navy-900),var(--navy-700));
color:white;
text-align:center;
padding:18px;
margin-top:40px;
}
</style>
</head>
<body>

<div class="topbar">
<h4>Muhammad Umair — To-Do List App</h4>
</div>

<section class="hero">
<h2>Task Manager</h2>
<p>Add, edit, delete tasks and save automatically</p>
</section>

<div class="container" style="max-width:900px">

<div class="card-box">

<div class="input-group mb-3">
<input id="taskInput" class="form-control" placeholder="Enter task...">
<button class="btn btn-gold" onclick="addTask()">Add Task</button>
</div>

<div id="taskList"></div>

</div>
</div>

<footer>
2025 © Muhammad Umair — All Rights Reserved
</footer>

<script>
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

function save(){
localStorage.setItem("tasks", JSON.stringify(tasks));
render();
}

function addTask(){
let input=document.getElementById("taskInput");
if(input.value.trim()=="") return;

tasks.push({text:input.value, done:false});
input.value="";
save();
}

function deleteTask(i){
tasks.splice(i,1);
save();
}

function toggleTask(i){
tasks[i].done=!tasks[i].done;
save();
}

function editTask(i){
let newTask=prompt("Edit task:",tasks[i].text);
if(newTask!==null && newTask.trim()!=""){
tasks[i].text=newTask;
save();
}
}

function render(){
let list=document.getElementById("taskList");
list.innerHTML="";

tasks.forEach((t,i)=>{
list.innerHTML+=`
<div class="task ${t.done?'completed':''}">
<span onclick="toggleTask(${i})" style="cursor:pointer">${t.text}</span>
<div>
<button class="btn btn-sm btn-warning" onclick="editTask(${i})">Edit</button>
<button class="btn btn-sm btn-danger" onclick="deleteTask(${i})">Delete</button>
</div>
</div>
`;
});
}

render();
</script>

</body>
</html>
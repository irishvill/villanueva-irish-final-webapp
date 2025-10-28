//add user
function toggleConditionalFields(){
  const role = document.querySelector('select[name="role"]').value;
  const fields = document.getElementById('conditionalFields');
  const contact = document.getElementById('contactNumberField');
  const position = document.getElementById('positionField');
  const department = document.getElementById('departmentField');
  const note = document.getElementById('trainerNote');

  fields.classList.add('d-none');
  contact.classList.add('d-none');
  position.classList.add('d-none');
  department.classList.add('d-none');
  note.classList.add('d-none');

  if(role){
    fields.classList.remove('d-none');
    if(role==='employee'){ contact.classList.remove('d-none'); position.classList.remove('d-none'); department.classList.remove('d-none'); }
    if(role==='trainer'){ contact.classList.remove('d-none'); note.classList.remove('d-none'); }
    if(role==='admin'){ contact.classList.remove('d-none'); position.classList.remove('d-none'); }
  }
}
document.addEventListener('DOMContentLoaded', toggleConditionalFields);

//edit user
function toggleFields(){
  const role = document.getElementById('role').value;
  const container = document.getElementById('conditionalFields');
  container.style.display = 'none';
  if(role==='employee' || role==='trainer') container.style.display='block';
}
document.addEventListener('DOMContentLoaded', toggleFields);

function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('active');
}
//manage_courses
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("active");
}
//manage_trainings
  document.querySelectorAll('.sidebar a').forEach(a=>{
    a.addEventListener('click',()=>document.querySelector('.sidebar').classList.remove('active'));
  });
//manage user
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("active");
}
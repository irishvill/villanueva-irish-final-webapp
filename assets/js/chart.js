const ctx1 = document.getElementById('attendanceChart');
const ctx2 = document.getElementById('enrollmentChart');
const ctx3 = document.getElementById('sessionChart');

// Mock demo data (replace with API calls later)
new Chart(ctx1, {
  type: 'doughnut',
  data: {labels:['Present','Absent','Late'],
         datasets:[{data:[70,20,10]}]},
});
new Chart(ctx2, {
  type: 'bar',
  data: {labels:['Course A','Course B','Course C'],
         datasets:[{data:[5,10,3]}]},
});
new Chart(ctx3, {
  type: 'pie',
  data: {labels:['Trainer 1','Trainer 2','Trainer 3'],
         datasets:[{data:[3,4,5]}]},
});

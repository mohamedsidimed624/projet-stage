const ctx = document.getElementById('graph1').getContext('2d');
const chart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai'],
    datasets: [{
      label: 'Revenus mensuels',
      data: [300, 500, 400, 700, 900],
      borderColor: 'blue',
      fill: false
    }]
  }
});

const pie = document.getElementById('pieChart').getContext('2d');
new Chart(pie, {
  type: 'doughnut',
  data: {
    labels: ['Formations', 'Services', 'Abonnements'],
    datasets: [{
      data: [40, 30, 30],
      backgroundColor: ['green', 'orange', 'purple']
    }]
  }
});
import Chart from 'chart.js/auto';

// YachayPlay Teacher Charts
// Chart.js integration for teacher dashboard

document.addEventListener('DOMContentLoaded', function() {
    if (typeof chartData !== 'undefined' && typeof Chart !== 'undefined') {
        // Score Chart - Bar chart showing scores by student
        const scoreCtx = document.getElementById('scoreChart');
        if (scoreCtx) {
            new Chart(scoreCtx, {
                type: 'bar',
                data: {
                    labels: chartData.students.map(s => s.name),
                    datasets: [{
                        label: 'Puntaje Total',
                        data: chartData.students.map(s => s.score),
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(139, 92, 246, 0.8)'
                        ],
                        borderColor: [
                            'rgb(59, 130, 246)',
                            'rgb(16, 185, 129)',
                            'rgb(245, 158, 11)',
                            'rgb(239, 68, 68)',
                            'rgb(139, 92, 246)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 50,
                            title: {
                                display: true,
                                text: 'Puntos'
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });
        }

        // Accuracy Chart - Doughnut chart showing accuracy by game
        const accuracyCtx = document.getElementById('accuracyChart');
        if (accuracyCtx) {
            new Chart(accuracyCtx, {
                type: 'doughnut',
                data: {
                    labels: chartData.games.map(g => g.title),
                    datasets: [{
                        data: chartData.games.map(g => g.accuracy),
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: [
                            'rgb(59, 130, 246)',
                            'rgb(16, 185, 129)',
                            'rgb(245, 158, 11)',
                            'rgb(239, 68, 68)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    }
});

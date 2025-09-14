<div class="row mt-4">
    <div class="col-md-6">
        <canvas id="barChart"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="lineChart"></canvas>
    </div>
    <div class="col-md-6 mt-4">
        <canvas id="pieChart"></canvas>
    </div>
</div>

<script>
    const registros = <?php echo json_encode($registros); ?>;

    // Extraer datos
    const fechas = registros.map(r => r.fecha_entrada);
    const activos = registros.map(r => r.activo);

    // Datos de ejemplo para gráficas
    const barData = {
        labels: fechas,
        datasets: [{
            label: "Activos",
            data: activos.map(() => Math.floor(Math.random() * 100)),
            backgroundColor: "rgba(54, 162, 235, 0.6)"
        }]
    };

    const lineData = {
        labels: fechas,
        datasets: [{
            label: "Tendencia",
            data: activos.map(() => Math.floor(Math.random() * 100)),
            borderColor: "rgba(255, 99, 132, 1)",
            fill: false
        }]
    };

    const pieData = {
        labels: [...new Set(activos)],
        datasets: [{
            data: activos.map(() => Math.floor(Math.random() * 100)),
            backgroundColor: ["#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0"]
        }]
    };

    // Renderizar gráficas
    new Chart(document.getElementById("barChart"), { type: "bar", data: barData });
    new Chart(document.getElementById("lineChart"), { type: "line", data: lineData });
    new Chart(document.getElementById("pieChart"), { type: "pie", data: pieData });
</script>

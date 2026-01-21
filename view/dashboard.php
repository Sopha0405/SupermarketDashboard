<?php
  $stmt= $this->model->conex->prepare("SELECT SUM(total) as t_ventas FROM ventas");
  $stmt->execute();
  $total_ventas=$stmt->fetchColumn();
  $stmt= $this->model->conex->prepare("SELECT COUNT(id) as num_clientes FROM clientes");
  $stmt->execute();
  $total_clientes=$stmt->fetchColumn();  
  $stmt= $this->model->conex->prepare("SELECT COUNT(id) as num_productos FROM productos");
  $stmt->execute();
  $total_productos=$stmt->fetchColumn();
?>
<?php
try {
    $stmt = $this->model->conex->prepare("SELECT DATE(fecha) as fecha, 
            COUNT(*) as cantidad_ventas, 
            SUM(total) as total_ingresos, 
            COUNT(DISTINCT id_cliente) as clientes_unicos 
        FROM ventas 
        WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(fecha)
        ORDER BY fecha ASC");
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Inicializar arreglos
    $fechas = array();
    $datos_ventas = array();
    $datos_ingresos = array();
    $datos_clientes = array();

    for ($i = 6; $i >= 0; $i--) {
        $fecha = date('Y-m-d', strtotime("-$i day"));
        $fechas[$fecha] = $fecha;
        $datos_ventas[$fecha] = 0;
        $datos_ingresos[$fecha] = 0;
        $datos_clientes[$fecha] = 0;
    }
    // Procesar los resultados
    foreach($resultados as $fila) {
        $fecha = $fila->fecha; 
        if (isset($fechas[$fecha])) {
            $datos_ventas[$fecha] = (int)$fila->cantidad_ventas;
            $datos_ingresos[$fecha] = (float)$fila->total_ingresos;
            $datos_clientes[$fecha] = (int)$fila->clientes_unicos;
        }
    }
    // Preparar arreglos para JavaScript
    $fechas_js = array_values($fechas);
    $datos_ventas_js = array_values($datos_ventas);
    $datos_ingresos_js = array_values($datos_ingresos);
    $datos_clientes_js = array_values($datos_clientes);

} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<div class="main-content container-fluid">
    <div class="page-title">
        <h3>Dashboard</h3>
        <p class="text-subtitle text-muted">A good dashboard to display your statistics</p>
    </div>
    <section class="section">
        <div class="row mb-2">
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Ventas</h3>
                                <div class="card-right d-flex align-items-center">
                                    <p><?php echo number_format($total_ventas,2)?></p>
                                </div>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="canvas1" style="height:100px !important"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Clientes</h3>
                                <div class="card-right d-flex align-items-center">
                                    <p><?php echo number_format($total_clientes)?> </p>
                                </div>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="canvas2" style="height:100px !important"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>productos</h3>
                                <div class="card-right d-flex align-items-center">
                                <p><?php echo number_format($total_productos)?> </p>
                                </div>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="canvas3" style="height:100px !important"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Sales Today</h3>
                                <div class="card-right d-flex align-items-center">
                                    <p>423 </p>
                                </div>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="canvas4" style="height:100px !important"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class='card-heading p-1 pl-3'>Sales</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <div class="pl-3">
                                    <h1 class='mt-5'>$21,102</h1>
                                    <p class='text-xs'><span class="text-green"><i data-feather="bar-chart" width="15"></i> +19%</span> than last month</p>
                                    <div class="legends">
                                        <div class="legend d-flex flex-row align-items-center">
                                            <div class='w-3 h-3 rounded-full bg-info mr-2'></div><span class='text-xs'>Last Month</span>
                                        </div>
                                        <div class="legend d-flex flex-row align-items-center">
                                            <div class='w-3 h-3 rounded-full bg-blue mr-2'></div><span class='text-xs'>Current Month</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 col-12">
                                <canvas id="bar"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
             <!-- Reporte Dinamico -->
			<div class="card-body">
			  <h5 class="card-title">Reports <span>/Today</span></h5>
			  <!-- Line Chart -->
			  <div id="reportsChart"></div>
			  <script>
				// Obtener datos desde PHP
				var fechas = <?php echo json_encode($fechas_js); ?>;
				var datosVentas = <?php echo json_encode($datos_ventas_js); ?>;
				var datosIngresos = <?php echo json_encode($datos_ingresos_js); ?>;
				var datosClientes = <?php echo json_encode($datos_clientes_js); ?>;

				document.addEventListener("DOMContentLoaded", () => {
				  new ApexCharts(document.querySelector("#reportsChart"), {
					series: [{
					  name: 'Ventas',
					  data: datosVentas
					}, {
					  name: 'Ingresos',
					  data: datosIngresos
					}, {
					  name: 'Clientes',
					  data: datosClientes
					}],
					chart: {
					  height: 350,
					  type: 'area',
					  toolbar: {
						show: false
					  },
					},
					markers: {
					  size: 4
					},
					colors: ['#4154f1', '#2eca6a', '#ff771d'],
					fill: {
					  type: "gradient",
					  gradient: {
						shadeIntensity: 1,
						opacityFrom: 0.3,
						opacityTo: 0.4,
						stops: [0, 90, 100]
					  }
					},
					dataLabels: {
					  enabled: false
					},
					stroke: {
					  curve: 'smooth',
					  width: 2
					},
					xaxis: {
					  categories: fechas
					},
					tooltip: {
					  x: {
						format: 'yyyy-MM-dd'
					  },
					}
				  }).render();
				});
			  </script>
			  <!-- End Line Chart -->
			</div>
            </div>
            
            <div class="col-md-4">
                <div class="card ">
                    <div class="card-header">
                        <h4>Your Earnings</h4>
                    </div>
                    <div class="card-body">
                        <div id="radialBars"></div>
                        <div class="text-center mb-5">
                            <h6>From last month</h6>
                            <h1 class='text-green'>+$2,134</h1>
                        </div>
                    </div>
                </div>
                <div class="card widget-todo">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="card-title d-flex">
                            <i class='bx bx-check font-medium-5 pl-25 pr-75'></i>Progress
                        </h4>
                
                    </div>
                    <div class="card-body px-0 py-1">
                        <table class='table table-borderless'>
                            <tr>
                                <td class='col-3'>UI Design</td>
                                <td class='col-6'>
                                    <div class="progress progress-info">
                                        <div class="progress-bar" role="progressbar" style="width: 60%" aria-valuenow="0"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                                <td class='col-3 text-center'>60%</td>
                            </tr>
                            <tr>
                                <td class='col-3'>VueJS</td>
                                <td class='col-6'>
                                    <div class="progress progress-success">
                                        <div class="progress-bar" role="progressbar" style="width: 35%" aria-valuenow="0"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                                <td class='col-3 text-center'>30%</td>
                            </tr>
                            <tr>
                                <td class='col-3'>Laravel</td>
                                <td class='col-6'>
                                    <div class="progress progress-danger">
                                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="0"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                                <td class='col-3 text-center'>50%</td>
                            </tr>
                            <tr>
                                <td class='col-3'>ReactJS</td>
                                <td class='col-6'>
                                    <div class="progress progress-primary">
                                        <div class="progress-bar" role="progressbar" style="width: 80%" aria-valuenow="0"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                                <td class='col-3 text-center'>80%</td>
                            </tr>
                            <tr>
                                <td class='col-3'>Go</td>
                                <td class='col-6'>
                                    <div class="progress progress-secondary">
                                        <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="0"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </td>
                                <td class='col-3 text-center'>65%</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</div>

<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl overscroll-y-contain">
    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <x-card title="Total Dogs" :value="$totalDogs" />
        <x-card title="Studs Count" :value="$studCount" />
        <x-card title="Bitches Count" :value="$bitchCount" />
    </div>

    <div class="grid auto-rows-min gap-4 md:grid-cols-4 mt-4">
        <div class=" border dark:border-white/10 rounded-2xl p-4 flex flex-col justify-between">
            <div class="w-full flex items-center justify-between text-xl dark:text-zinc-400 font-semibold">
                <h3>Dogs Status</h3>
                <span>{{ $totalDogs }}</span>
            </div>
            <div class="w-full flex justify-center items-center">
                <div
                    class="relative 2xl:h-[280px] 2xl:w-[280px] lg:h-[230px] lg:w-[230px] mt-8 flex justify-center items-center">
                    <canvas id="status-chart"></canvas>
                </div>

            </div>
        </div>
        <div class="border dark:border-white/10 rounded-2xl p-4">
            <div class="w-full flex items-center justify-between text-xl dark:text-zinc-400 font-semibold">
                <h3>Sale Status</h3>
            </div>
            <div
                class="relative 2xl:h-[280px] 2xl:w-[280px] lg:h-[230px] lg:w-[230px] mt-8 flex justify-center items-center">
                <canvas id="sale-chart"></canvas>
            </div>

        </div>
        <div class="col-span-2 border dark:border-white/10 dark:text-shadow-zinc-400 rounded-2xl p-4">

        </div>
    </div>

    <div class="mt-4">
        <livewire:dogs-table />
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="module">
    const dogChart = document.getElementById('status-chart');
    const saleChart = document.getElementById('sale-chart');
    let statusChart;
    let salesChart;

    function createChart({name,  labels = ['Active','Pending','Suspended'], dataValues = [], type = 'doughnut', backgroundColor = ['#039855', '#EEA23E', '#E33B32'], cutOut = true}) {
       return new Chart(name, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    borderWidth: 0,
                    backgroundColor: backgroundColor,
                    hoverOffset: 4
                }],
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 12,
                            font: {
                                size: 14
                            },
                            color: '#666',
                            boxWidth: 6,
                            boxHeight: 6
                        }
                    }
                },
                cutout: cutOut && '50%',
                responsive: true,
                maintainAspectRatio: true
            },
        });
    }

    function updateChart(data) {
        if (statusChart){
            statusChart.destroy()
        }

        if (salesChart){
            salesChart.destroy()
        }
         console.log(data.status)
         statusChart = createChart({name: dogChart, dataValues: data['status']});
         salesChart = createChart({name:saleChart, labels:['For Sale', 'Not For Sale', 'Reserved'], dataValues:data['sale'], type:'pie', backgroundColor:['#039855', '#E33B32','#EEA23E'], cutOut: false });

    }

     statusChart = createChart({name: dogChart, dataValues: @js([$activeDogs, $pendingDogs, $suspendedDogs])});
     salesChart = createChart({name:saleChart, labels:['For Sale', 'Not For Sale', 'Reserved'], dataValues:@js([$forSale, $notForSale, $reservedDogs]), type:'pie', backgroundColor:['#039855', '#E33B32','#EEA23E'], cutOut: false });
     document.addEventListener('livewire:initialized', () => {
            Livewire.on('updateChart', (data) => {
                updateChart(data);
            });
        });


</script>


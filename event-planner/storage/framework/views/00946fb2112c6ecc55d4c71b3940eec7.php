

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <h1 class="text-xl sm:text-2xl lg:text-3xl font-semibold text-white">Admin Dashboard</h1>
    <div class="flex items-center gap-3 w-full sm:w-auto">
      <button id="refresh-stats" class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition text-sm sm:text-base">Refresh</button>
    </div>
  </div>

  <!-- Stats Cards with Sparklines -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
    <div class="stat bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white"><?php echo e(number_format($totalUsers)); ?></div>
          <div class="text-sm text-gray-400 mt-1">Total Users</div>
        </div>
        <div class="sparkline-container">
          <canvas class="sparkline" data-values='<?php echo json_encode($monthlyEventCounts ?? [], 15, 512) ?>' data-color="#60a5fa"></canvas>
        </div>
      </div>
    </div>

    <div class="stat bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white"><?php echo e(number_format($totalEvents)); ?></div>
          <div class="text-sm text-gray-400 mt-1">Total Events</div>
        </div>
        <div class="sparkline-container">
          <canvas class="sparkline" data-values='<?php echo json_encode($monthlyEventCounts ?? [], 15, 512) ?>' data-color="#34d399"></canvas>
        </div>
      </div>
    </div>

    <div class="stat bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white">₹<?php echo e(number_format($totalBudget / 1000, 1)); ?>k</div>
          <div class="text-sm text-gray-400 mt-1">Total Budget</div>
        </div>
        <div class="sparkline-container">
          <canvas class="sparkline" data-values='<?php echo json_encode($monthlyBudgetSums ?? [], 15, 512) ?>' data-color="#fb923c"></canvas>
        </div>
      </div>
    </div>

    <div class="stat bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white"><?php echo e(number_format($totalVendors)); ?></div>
          <div class="text-sm text-gray-400 mt-1">Total Vendors</div>
        </div>
        <div class="sparkline-container">
          <canvas class="sparkline" data-values='<?php echo json_encode($eventTypeCounts ?? $monthlyEventCounts ?? [], 15, 512) ?>' data-color="#a78bfa"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Additional Info Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    <div class="bg-gray-900/70 border border-gray-800 p-4 rounded-lg">
      <div class="text-sm text-gray-400">Upcoming Events</div>
      <div class="mt-2 text-lg font-medium text-white"><?php echo e($upcomingEvents->count()); ?></div>
      <ul class="mt-3 space-y-2 text-sm text-gray-300">
        <?php $__empty_1 = true; $__currentLoopData = $upcomingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <li class="flex justify-between items-center">
            <a href="<?php echo e(route('events.show', $event->id)); ?>" class="hover:text-emerald-400 transition"><?php echo e($event->name); ?></a>
            <span class="text-gray-400"><?php echo e($event->event_date->format('M j, Y')); ?></span>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <li class="text-gray-400">No upcoming events.</li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="bg-gray-900/70 border border-gray-800 p-4 rounded-lg">
      <div class="text-sm text-gray-400">RSVPs</div>
      <div class="mt-2 text-lg font-medium text-white"><?php echo e($totalRsvps); ?></div>
      <div class="mt-3 text-sm text-gray-400">Confirmed: <?php echo e($confirmedRsvps); ?> · Pending: <?php echo e($pendingRsvps); ?></div>
    </div>

    <div class="bg-gray-900/70 border border-gray-800 p-4 rounded-lg">
      <div class="text-sm text-gray-400">Budget</div>
      <div class="mt-2 text-lg font-medium text-white">₹<?php echo e(number_format($totalBudget,2)); ?></div>
      <div class="mt-3 text-sm text-gray-400">Spent: ₹<?php echo e(number_format($spentAmount,2)); ?> · Remaining: ₹<?php echo e(number_format($remainingAmount,2)); ?></div>
    </div>
  </div>

  <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <div class="bg-gray-900/70 border border-gray-800 p-4 sm:p-5 rounded-lg">
      <h3 class="text-base sm:text-lg font-medium text-white">Events Per Month</h3>
      <div class="mt-4 h-[250px] sm:h-[280px]">
        <canvas id="eventsChart" class="w-full h-full"></canvas>
      </div>
    </div>
    <div class="bg-gray-900/70 border border-gray-800 p-4 sm:p-5 rounded-lg">
      <h3 class="text-base sm:text-lg font-medium text-white">RSVP Breakdown</h3>
      <div class="mt-4 h-[250px] sm:h-[280px] flex items-center justify-center">
        <div class="w-full max-w-[280px] h-full">
          <canvas id="rsvpChart" class="w-full h-full"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const refreshBtn = document.getElementById('refresh-stats');
    refreshBtn?.addEventListener('click', function(){
        location.reload();
    });

    // Initialize sparklines
    document.querySelectorAll('.sparkline').forEach(canvas => {
        const values = JSON.parse(canvas.getAttribute('data-values') || '[]');
        const color = canvas.getAttribute('data-color') || '#6366f1';
        
        if (values.length > 0) {
            new Chart(canvas, {
                type: 'line',
                data: {
                    labels: values.map((_, i) => i),
                    datasets: [{
                        data: values,
                        borderColor: color,
                        backgroundColor: color + '20',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        }
    });

    // Events per month chart
    (function(){
      const canvas = document.getElementById('eventsChart'); 
      if(!canvas) return;
      const ctx = canvas.getContext('2d');
      
      const monthsData = <?php echo json_encode($months, 15, 512) ?>;
      const countsData = <?php echo json_encode($monthlyEventCounts, 15, 512) ?>;
      
      new Chart(ctx, {
        type: 'line',
        data: { 
          labels: monthsData, 
          datasets:[{ 
            label:'Events', 
            data: countsData, 
            borderColor:'#6366f1', 
            backgroundColor:'rgba(99,102,241,0.12)', 
            fill:true,
            tension: 0.4
          }] 
        },
        options: { 
          responsive:true, 
          maintainAspectRatio: false,
          scales:{ 
            y:{ beginAtZero:true, ticks: { color: '#9ca3af' }, grid: { color: '#374151' } },
            x:{ ticks: { color: '#9ca3af' }, grid: { color: '#374151' } }
          },
          plugins: {
            legend: { labels: { color: '#9ca3af' } }
          }
        }
      });
    })();

    // RSVP doughnut chart
    (function(){
      const canvas = document.getElementById('rsvpChart'); 
      if(!canvas) return;
      const total = parseInt('<?php echo e($totalRsvps ?? 0); ?>',10)||0;
      const confirmed = parseInt('<?php echo e($confirmedRsvps ?? 0); ?>',10)||0;
      const pending = parseInt('<?php echo e($pendingRsvps ?? 0); ?>',10)||0;
      const others = Math.max(0, total - confirmed - pending);
      new Chart(canvas, { 
        type:'doughnut', 
        data:{ 
          labels:['Confirmed','Pending','Other'], 
          datasets:[{ 
            data:[confirmed,pending,others], 
            backgroundColor:['#10b981','#f59e0b','#64748b'] 
          }] 
        }, 
        options:{ 
          responsive:true,
          plugins: {
            legend: { labels: { color: '#9ca3af' } }
          }
        } 
      });
    })();
});
</script>
<?php $__env->stopSection(); ?>
                               

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
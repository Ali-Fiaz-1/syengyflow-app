<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<aside 
    x-data="{ open: false }" {{-- Set to 'true' by default for better initial viewing --}}
    class="bg-black/20  backdrop-blur-lg rounded-3xl shadow-3xl shadow-indigo-200/50 sticky top-6
           transition-all duration-700 ease-in-out border border-blue-900 flex flex-col z-20"
    :class="open ? 'w-full lg:w-96 p-6 h-[calc(100vh-3rem)]' : 'w-20 p-3 h-auto'"
>
    <div class="flex justify-end" :class="open ? 'mb-4' : 'mb-0'">
        <button 
            @click="open = !open" 
            class="text-gray-500 hover:text-white hover:bg-[#0771B8] w-8 h-8 rounded-full 
                   flex items-center justify-center transition-all duration-300 focus:outline-none ring-2 ring-transparent hover:ring-indigo-300"
            :title="open ? 'Collapse Sidebar' : 'Expand Sidebar'"
        >
            <i class="fa-solid" :class="open ? 'fa-angle-left' : 'fa-angle-right'"></i>
        </button>
    </div>

    <div x-show="open" x-transition:enter.duration.500ms x-transition:leave.duration.300ms class="flex-grow flex flex-col overflow-y-auto">
        
        <div class="flex flex-col items-center text-center pb-6 border-b border-gray-100 mb-6">
            <div class="relative inline-block mb-4">
                {{-- Enhanced Profile Image Ring --}}
                <div class="p-[3px] rounded-full bg-gradient-to-br from-[#0771B8] to-[#4DA9E0] shadow-xl relative transform transition-transform hover:scale-[1.03] ring-4 ring-indigo-100/70">
                    <img src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : asset('images/default-user.png') }}" 
                        alt="Profile"
                        class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-inner"
                        id="profileImagePreview"
                    >
                    {{-- Camera Button --}}
                    <a href="{{ route('employee.image.edit') }}"
                        class="absolute bottom-0 right-0 transform translate-x-1/4 translate-y-1/4 w-8 h-8 rounded-full 
                                bg-green-500 text-white flex items-center justify-center shadow-xl hover:bg-green-600 
                                transition-all duration-300 z-10 border-3 border-white ring-2 ring-white"
                        title="Change Profile Photo"
                    >
                        <i class="fa-solid fa-camera text-xs"></i> 
                    </a>
                </div>
            </div>

            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">{{ Auth::user()->name }}</h2>
            <p class="text-sm font-medium text-indigo-600 mt-1">{{ Auth::user()->employeeDetail->department ?? 'General Employee' }}</p>
        </div>

        <div class="mt-2 space-y-3 text-sm text-gray-600 px-2 bg-gray-50 p-4 rounded-xl shadow-inner">
            <h3 class="text-xs font-semibold uppercase text-gray-500 mb-2">Contact Info</h3>
            <div class="flex items-center gap-3 p-2 rounded hover:bg-white transition duration-200 shadow-sm border border-gray-100">
                <i class="fa-solid fa-envelope text-lg text-blue-700 w-4 text-center"></i>
                <span class="truncate">{{ Auth::user()->email }}</span>
            </div>
            <div class="flex items-center gap-3 p-2 rounded hover:bg-white transition duration-200 shadow-sm border border-gray-100">
                <i class="fa-solid fa-location-dot text-lg text-blue-700 w-4 text-center"></i>
                <span class="truncate">{{ Auth::user()->employeeDetail->address ?? 'Location not set' }}</span>
            </div>
            <div class="flex items-center gap-3 p-2 rounded hover:bg-white transition duration-200 shadow-sm border border-gray-100">
                <i class="fa-solid fa-phone-volume text-lg text-blue-700 w-4 text-center"></i>
                <span class="truncate">{{ Auth::user()->employeeDetail->cell_number ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="mt-6 p-4 rounded-xl bg-indigo-50/50 border border-indigo-200">
            <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center">
                <i class="fa-solid fa-chart-line text-xl mr-2 text-indigo-600"></i> Performance Snapshot
            </h3>
            <div class="h-48">
                <canvas id="profileChart"></canvas>
            </div>
        </div>
        
        <div class="flex justify-around gap-4 mt-6 pt-4 border-t border-gray-100">
            <button class="flex-1 p-3 rounded-xl bg-indigo-100 text-indigo-600 transition-all duration-300 shadow-lg hover:bg-indigo-600 hover:text-white hover:shadow-xl" title="Notifications">
                <i class="fa-solid fa-bell text-lg mr-2"></i> <span class="font-semibold">Alerts</span>
            </button>
            <button class="flex-1 p-3 rounded-xl bg-green-100 text-green-600 transition-all duration-300 shadow-lg hover:bg-green-600 hover:text-white hover:shadow-xl" title="Chats">
                <i class="fa-solid fa-comments text-lg mr-2"></i> <span class="font-semibold">Chat</span>
            </button>
        </div>

    </div>

    <div x-show="!open" x-transition:enter.duration.500ms x-transition:leave.duration.300ms 
         class="flex flex-col items-center space-y-8 text-[#0771B8] pt-2">
        
        <div class="relative transform transition-transform hover:scale-110">
            <img 
                src="{{ Auth::user()->employeeDetail ? asset('storage/' . Auth::user()->employeeDetail->employee_image_path) : asset('images/default-user.png') }}" 
                class="w-12 h-12 rounded-full border-3 border-indigo-600 shadow-lg"
            >
            {{-- Online Status Indicator --}}
            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white transform translate-x-1/4 translate-y-1/4"></span>
        </div>

        <div class="flex flex-col items-center space-y-8">
            <button title="Notifications" class="hover:text-black transition transform hover:scale-125"><i class="fa-solid fa-bell text-xl"></i></button>
            <button title="Announcements" class="hover:text-black transition transform hover:scale-125"><i class="fa-solid fa-bullhorn text-xl"></i></button>
            <button title="Chats" class="hover:text-black transition transform hover:scale-125"><i class="fa-solid fa-comments text-xl"></i></button>
            {{-- Example of a Quick Action in Minimized View --}}
            <button title="Quick Settings" class="hover:text-black transition transform hover:scale-125"><i class="fa-solid fa-gear text-xl"></i></button>
        </div>
    </div>
</aside>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('profileChart')?.getContext('2d');
    if (!ctx) return;
    
    // Custom gradient for a richer look
    const gradient = ctx.createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0, '#0771B8'); // Dark Blue
    gradient.addColorStop(0.7, '#4DA9E0'); // Light Blue
    gradient.addColorStop(1, '#ffffff00'); // Fading to transparent

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Performance',
                data: [10, 14, 18, 12, 20, 16],
                backgroundColor: gradient,
                borderRadius: 8,
                barThickness: 16,
                borderColor: '#0771B8', 
                borderWidth: 1 
            }]
        },
        options: {
            plugins: { legend: { display:true, position: 'bottom', labels: { boxWidth: 10 } } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false }, 
                    ticks: { display: true, color: 'gray' }
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: 'gray' }
                }
            },
            animation: { duration: 800, easing: 'easeOutCubic' },
            responsive: true,
            maintainAspectRatio: false, // Set to false to allow the h-48 class to control height
            layout: { padding: { top: 5, bottom: 5, left: 0, right: 0 } }
        }
    });
});
</script>


 @extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Page Header -->
    <section class="text-center py-10 fade-in">
        <h2 class="text-3xl sm:text-4xl font-bold text-blue-600 mb-2">All Users</h2>
        <p class="text-gray-500 text-sm">Search and view user details</p>
    </section>

    <!-- Search Bar -->
    <div class="max-w-3xl mx-auto px-6 mb-10 fade-in">
        <div class="relative">
            <input type="text" id="userSearch" placeholder="Search user by name or email..."
                class="w-full rounded-full border border-gray-300 py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 16.65z" />
            </svg>
        </div>
    </div>

    <!-- User Grid -->
    <main class="max-w-6xl mx-auto px-6 pb-16 fade-in">
        <div id="userList" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($users as $user)
                <a href="{{ route('salesman-tasks.user', $user->id) }}" 
                   class="user-card block bg-white rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 duration-300 border border-gray-100">
                    <div class="p-6 flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-lg shadow-md">
                            {{ strtoupper(substr($user->name ?? $user->email, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-gray-800 font-semibold text-lg hover:text-blue-600 transition name">
                                {{ $user->name ?? 'Unnamed User' }}
                            </h3>
                            <p class="text-gray-500 text-sm email">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 py-2 px-6 text-blue-600 text-sm font-medium flex justify-between items-center">
                        <span>View Details</span>
                        <svg xmlns="http://www.w3.org/2000/svg" 
                             class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

        @if($users->isEmpty())
            <div class="text-center py-20 text-gray-500 text-lg">
                No users found.
            </div>
        @endif
    </main>

    <!-- Search Filter Script -->
    <script>
        const searchInput = document.getElementById('userSearch');
        const userCards = document.querySelectorAll('.user-card');

        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            userCards.forEach(card => {
                const name = card.querySelector('.name').textContent.toLowerCase();
                const email = card.querySelector('.email').textContent.toLowerCase();
                if (name.includes(value) || email.includes(value)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>

</body>
</html>

@endsection
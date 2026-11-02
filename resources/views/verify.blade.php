<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Salary Slips </title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

   <style>
    body {
      font-family: 'Poppins', sans-serif;
    
    
   
    }
        .verification-card {
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

  </style>
</head>
<body>
  
  

  @extends('employeeheader')

@section('title', 'Employee Dashboard')

@section('content')


    <main class="main-content  min-h-screen flex items-center justify-center py-10 px-0 md:px-4">


  <div class="verification-container w-[95%] sm:w-[90%] md:max-w-5xl mx-auto p-0 md:p-4 sm:p-6">
    <div class="verification-card bg-white/90 border border-indigo-100 shadow-2xl rounded-2xl overflow-hidden transition-all duration-300 hover:scale-[1.01] hover:shadow-indigo-300/40">

      <!-- Header -->
      <div class="card-header bg-gradient-to-r from-indigo-700 to-indigo-500 p-6 text-white">
        <div class="flex items-start gap-4">
          <div class="card-icon bg-white/20 p-3 rounded-xl flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m5.618-4.275a11.012 11.012 0 010 14.555A11.012 11.012 0 013.382 7.275A10.99 10.99 0 0112 2c2.403 0 4.673.873 6.47 2.403z" />
            </svg>
          </div>
          <div>
            
            <p class="text-sm text-indigo-200 mt-1">Confirm your corporate identity details</p>
          </div>
        </div>
      </div>

      <!-- Body -->
      <div class="card-body p-6 sm:p-8 bg-white/70">
        <form method="POST" action="{{ route('verify.store') }}" class="space-y-6">
          @csrf
          <input type="hidden" name="redirect" value="{{ $redirect }}">

          <!-- Full Name -->
          <div>
            <label class="block text-gray-700 font-medium mb-2 text-sm">Full Name 
              <span class="text-red-500">*</span>
            </label>
            <input 
              type="text" 
              name="name" 
              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none placeholder:text-gray-400 placeholder:text-sm transition duration-150"
              placeholder="Your name as per official records"
              required
            >
            <p class="text-xs text-gray-400 mt-1">Enter your complete legal name.</p>
          </div>

          <!-- Employee ID -->
          <div>
            <label class="block text-gray-700 font-medium mb-2 text-sm">Employee ID 
              <span class="text-red-500">*</span>
            </label>
            <input 
              type="text" 
              name="employee_id" 
              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none placeholder:text-gray-400 placeholder:text-sm transition duration-150"
              placeholder="Your unique employee ID number"
              required
            >
            <p class="text-xs text-gray-400 mt-1">Use your assigned employee identification number.</p>
          </div>

          <!-- Department -->
          <div>
            <label class="block text-gray-700 font-medium mb-2 text-sm">Department 
              <span class="text-red-500">*</span>
            </label>
            <select 
              name="department" 
              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none bg-white appearance-none placeholder:text-gray-400 placeholder:text-sm transition duration-150"
              required
            >
              <option value="" disabled selected>Select your active department</option>
              @foreach($departments as $dept)
                <option value="{{ $dept }}">{{ $dept }}</option>
              @endforeach
            </select>
            <p class="text-xs text-gray-400 mt-1">Choose the department you currently work in.</p>
          </div>

          <!-- Submit Button -->
          <button 
            type="submit"
            class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3.5 rounded-lg transition-all duration-300 ease-in-out shadow-md shadow-indigo-500/40 flex items-center justify-center gap-2 transform hover:scale-[1.02] active:scale-[0.98]"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            Submit for Verification
          </button>
        </form>
      </div>

  
      </div>

    </div>
  </div>
  <!-- Custom Responsive CSS -->
  <style>
    @media (max-width: 768px) {
      .card-header {
        text-align: center;
      }
      .header-content {
        flex-direction: column;
        align-items: center;
        text-align: start;
      }
      .font-poppins {
    font-family: 'Poppins', sans-serif;
}
      .card-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
      }
    }

    @media (max-width: 480px) {
      .card-title {
        font-size: 1.25rem;
      }
      .form-input {
        padding: 10px 12px;
        font-size: 14px;
      }
      .verify-btn {
        font-size: 14px;
        padding: 10px;
      }
    }

    @media (max-width: 355px) {
      .card-header {
        padding: 1rem;
      }
      .card-body {
        padding: 1rem;
      }
      .card-title {
        font-size: 1.1rem;
      }
      .form-input {
        font-size: 13px;
      }
      .verify-btn {
        padding: 0.7rem;
        font-size: 13px;
      }
    }
  </style>
</main>


@endsection

  
 



</body>
</html>


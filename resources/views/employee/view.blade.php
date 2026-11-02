<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


</head>
<body>
  
@extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<main class="flex flex-col justify-center items-center ">


      <!-- pty main area for your future content -->
 <main class="w-full md:max-w-6xl bg-white/80 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden border border-gray-200">

  <!-- HEADER -->
  <div class="bg-gradient-to-r from-indigo-600 via-blue-600 to-sky-500 p-6 sm:p-8 flex flex-col md:flex-row items-center gap-6 text-white text-center md:text-left">
    <div class="relative group">
      <img src="{{ asset('storage/' . $employeeDetail->employee_image_path) }}"
           alt="Employee Photo"
           class="w-36 h-36 sm:w-36 sm:h-36 md:w-32 md:h-32 rounded-full object-cover border-4 border-white shadow-xl transition-transform duration-300 group-hover:scale-105">
      <a href="{{ route('employee.image.edit') }}"
         class="absolute bottom-2 right-2 bg-white text-indigo-600 text-xs font-semibold px-2 py-1 rounded-full opacity-0 group-hover:opacity-100 transition duration-300 shadow-md">
        <i class="fas fa-camera mr-1"></i> Change
      </a>
    </div>
    <div>
      <h1 class="text-2xl sm:text-xl font-bold">{{ $employeeDetail->employee_name }}</h1>
      <div class="flex flex-wrap justify-center md:justify-start gap-3 sm:gap-4 text-blue-100 mt-2 text-sm sm:text-base">
        <span><i class="fas fa-building mr-2"></i>{{ $employeeDetail->department }}</span>
        <span><i class="fas fa-phone mr-2"></i>{{ $employeeDetail->cell_number }}</span>
      </div>
    </div>
  </div>

  <!-- BODY CONTENT -->
  <div class="p-4 sm:p-8 space-y-10 text-[16px] sm:text-base">

    <!-- PERSONAL INFORMATION -->
    <section>
      <div class="flex items-center gap-3 mb-5">
        <i class="fas fa-user-circle text-indigo-600 text-2xl"></i>
        <h2 class="text-xl font-semibold text-gray-800">Personal Information</h2>
      </div>

      <div class="overflow-x-auto rounded-2xl shadow-md border border-gray-200 bg-white/70 backdrop-blur">
        <table class="min-w-full divide-y divide-gray-200">
          <tbody class="divide-y divide-gray-100">
            <tr class="hover:bg-blue-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600 w-1/3">CNIC Front</td>
              <td class="px-4 sm:px-6 py-4">
                <img src="{{ asset('storage/' . $employeeDetail->cnic_front_path) }}"
                     class="w-[140px] h-auto md:h-28 md:w-auto rounded-lg shadow-md border border-gray-200 hover:scale-105 transition duration-300">
              </td>
            </tr>
            <tr class="hover:bg-blue-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">CNIC Back</td>
              <td class="px-4 sm:px-6 py-4">
                <img src="{{ asset('storage/' . $employeeDetail->cnic_back_path) }}"
                     class="w-[140px] h-auto md:h-28 md:w-auto rounded-lg shadow-md border border-gray-200 hover:scale-105 transition duration-300">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- EMERGENCY CONTACT -->
    <section>
      <div class="flex items-center gap-3 mb-5">
        <i class="fas fa-triangle-exclamation text-red-500 text-2xl"></i>
        <h2 class="text-xl font-semibold text-gray-800">Emergency Contact</h2>
      </div>

      <div class="overflow-x-auto rounded-2xl shadow-md border border-gray-200 bg-white/70 backdrop-blur">
        <table class="min-w-full divide-y divide-gray-200">
          <tbody class="divide-y divide-gray-100">
            <tr class="hover:bg-red-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600 w-1/3">Contact Name</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->emergency_contact_name }}</td>
            </tr>
            <tr class="hover:bg-red-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">Relationship</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->emergency_relation }}</td>
            </tr>
            <tr class="hover:bg-red-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">Contact Number</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->emergency_cell_number }}</td>
            </tr>
            <tr class="hover:bg-red-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">CNIC Front</td>
              <td class="px-4 sm:px-6 py-4">
                <img src="{{ asset('storage/' . $employeeDetail->emergency_cnic_front_path) }}"
                     class="w-[140px] h-auto md:h-28 md:w-auto rounded-lg border border-gray-200 shadow-sm hover:scale-105 transition duration-300">
              </td>
            </tr>
            <tr class="hover:bg-red-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">CNIC Back</td>
              <td class="px-4 sm:px-6 py-4">
                <img src="{{ asset('storage/' . $employeeDetail->emergency_cnic_back_path) }}"
                     class="w-[140px] h-auto md:h-28 md:w-auto rounded-lg border border-gray-200 shadow-sm hover:scale-105 transition duration-300">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- BANK INFORMATION -->
    <section>
      <div class="flex items-center gap-3 mb-5">
        <i class="fas fa-building-columns text-green-600 text-2xl"></i>
        <h2 class="text-xl font-semibold text-gray-800">Bank Information</h2>
      </div>

      <div class="overflow-x-auto rounded-2xl shadow-md border border-gray-200 bg-white/70 backdrop-blur">
        <table class="min-w-full divide-y divide-gray-200">
          <tbody class="divide-y divide-gray-100">
            <tr class="hover:bg-green-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600 w-1/3">Bank Name</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->bank_name }}</td>
            </tr>
            <tr class="hover:bg-green-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">Account Title</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->account_title }}</td>
            </tr>
            <tr class="hover:bg-green-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">Account Number</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->account_number }}</td>
            </tr>
            <tr class="hover:bg-green-50 transition">
              <td class="px-4 sm:px-6 py-4 font-medium text-gray-600">IBAN</td>
              <td class="px-4 sm:px-6 py-4 text-gray-800">{{ $employeeDetail->iban }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</main>






     

@endsection

</body>
</html>



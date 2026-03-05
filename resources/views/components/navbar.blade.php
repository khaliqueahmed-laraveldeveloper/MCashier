<div class="container">

<div>
    <div class="navbar bg-base-100 shadow-sm">
  <div class="flex-1">
    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-15 h-auto rounded-full border-2 border-gray-300">
  </div>
  <div class="flex-none">
    <ul class="menu px-1">
    
      <li>
        <a href="{{ route('user.logout') }}" class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-full transition duration-200 border-red-500" >LogOut</a>
      </li>
     
    </ul>
  </div>
</div>
</div>
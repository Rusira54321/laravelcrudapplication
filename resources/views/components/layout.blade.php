<html>
    <head>
        <title>Document</title>
        @vite('resources/css/app.css')
    </head>
    <body>
        @if(session('success'))
            <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
                    {{session('success')}}
            </div>
        @endif
        <header class="bg-gradient-to-r from-red-600 via-amber-400 to-yellow-300 shadow-lg  py-6 px-10 ">
            <nav class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="inline-block bg-white rounded-full p-2 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-red-600">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2m8-10h2M2 12H4m15.364-7.364l1.414 1.414M4.222 19.778l1.414-1.414M19.778 19.778l-1.414-1.414M4.222 4.222l1.414 1.414" />
                        </svg>
                    </span>
                    <h1 class="text-white text-4xl font-extrabold tracking-wide drop-shadow-lg">Ninja Network</h1>
                </div>
                <div class="flex gap-6">
                    <a href="{{route('ninjas.getalldata')}}" class="text-white font-semibold px-4 py-2 rounded hover:bg-amber-300 hover:text-gray-900 transition duration-300">All Ninjas</a>
                    <a href="{{route('ninjas.createNinja')}}" class="text-white font-semibold px-4 py-2 rounded hover:bg-amber-300 hover:text-gray-900 transition duration-300 border border-white">Create New Ninja</a>
                </div>
            </nav>
        </header>
        <main>
                {{$slot}}
        </main>
    </body>
</html>
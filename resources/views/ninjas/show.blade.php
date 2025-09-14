<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-red-300 via-amber-100 to-yellow-50 p-6 flex flex-col items-center justify-start">
        <div class="bg-white bg-opacity-90 rounded-3xl shadow-2xl p-8 w-full max-w-lg mb-8">
            <h2 class="text-3xl font-extrabold text-red-600 mb-6 drop-shadow-lg text-center">Details for Ninja {{$Ninja->name}}</h2>
            <div class="mb-6">
                <span class="block text-lg font-semibold text-gray-700 mb-2">Skill:</span>
                <p class="text-xl text-amber-700 font-bold">{{$Ninja->skill}}</p>
            </div>
            <div class="mb-6">
                <span class="block text-lg font-semibold text-gray-700 mb-2">Bio:</span>
                <p class="text-base text-gray-800">{{$Ninja->bio}}</p>
            </div>
        </div>
        <div class="bg-white bg-opacity-95 border-2 border-amber-400 rounded-2xl shadow-lg px-8 py-6 w-full max-w-lg mb-8">
            <h3 class="text-xl font-bold text-amber-700 mb-4 text-center flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" /></svg>
                Dojo Confirmation
            </h3>
            <div class="mb-4">
                <span class="block text-gray-700 font-semibold">Dojo name:</span>
                <p class="text-lg text-red-600 font-bold">{{$Ninja->dojo->name}}</p>
            </div>
            <div class="mb-4">
                <span class="block text-gray-700 font-semibold">Location:</span>
                <p class="text-base text-amber-700 font-semibold">{{$Ninja->dojo->location}}</p>
            </div>
            <div class="mb-4">
                <span class="block text-gray-700 font-semibold">About the Dojo:</span>
                <p class="text-base text-gray-800">{{$Ninja->dojo->description}}</p>
            </div>
        </div>
        <form action="{{route('ninjas.destroy',$Ninja->id)}}" method="POST" class="w-full max-w-lg mb-8">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-red-600 text-white font-bold py-3 rounded-full shadow-lg hover:bg-amber-300 hover:text-gray-900 transition duration-300 text-xl flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                Delete Ninja
            </button>
        </form>
    </div>
</x-layout>
<x-layout>
    <div class="bg-gradient-to-br from-red-200 via-amber-100 to-red-100 min-h-screen p-10">
        <!-- Heading -->
        <div class="text-center">
            <h2 class="text-red-600 font-extrabold text-3xl tracking-wide drop-shadow-md">
                Currently Available Ninjas
            </h2>
            <p class="text-gray-600 mt-2">Choose your ninja wisely ⚔️</p>
        </div>

        <!-- Ninjas List -->
        <div class="mt-12 max-w-4xl mx-auto space-y-6">
            @foreach($information as $ninjas)
                <div class="bg-white shadow-lg rounded-2xl transition transform hover:scale-105 hover:shadow-2xl">
                    <x-card href="{{route('ninjas.show',$ninjas->id)}}">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800">
                            {{$ninjas->name}}
                        </h3>
                        <p>{{$ninjas->dojo->name}}</p>
                    </div>
                    </x-card>
                </div>
                
            @endforeach
    {{$information->links()}}
        </div>
    </div>
</x-layout>
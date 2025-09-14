<x-layout>
    <div class="min-h-screen bg-gradient-to-br from-red-300 via-amber-100 to-yellow-50 flex items-center justify-center p-6">
        <form action="{{route('ninjas.create')}}" method="post" class="bg-white bg-opacity-90 rounded-3xl shadow-2xl p-10 w-full max-w-lg">
            @csrf
            <h2 class="text-3xl font-extrabold text-red-600 mb-8 text-center drop-shadow-lg">Create a New Ninja</h2>
            <div class="mb-6">
                <label for="name" class="block text-lg font-semibold text-gray-700 mb-2">Ninja Name:</label>
                <input type="text" name="name" id="name" value="{{old('name')}}" required  class="w-full px-4 py-2 rounded-lg border border-amber-300 focus:outline-none focus:ring-2 focus:ring-red-400" />
            </div>
            <div class="mb-6">
                <label for="skill" class="block text-lg font-semibold text-gray-700 mb-2">Ninja Skill (0-100):</label>
                <input type="number" value="{{old('skill')}}" id="skill" name="skill" required class="w-full px-4 py-2 rounded-lg border border-amber-300 focus:outline-none focus:ring-2 focus:ring-red-400" />
            </div>
            <div class="mb-6">
                <label for="bio" class="block text-lg font-semibold text-gray-700 mb-2">Biography:</label>
                <textarea rows="5"  id="bio" name="bio" required class="w-full px-4 py-2 rounded-lg border border-amber-300 focus:outline-none focus:ring-2 focus:ring-red-400">{{old('bio')}}</textarea>
            </div>
            <div class="mb-8">
                <label for="dojo_id" class="block text-lg font-semibold text-gray-700 mb-2">Dojo:</label>
                <select id="dojo_id" name="dojo_id" required class="w-full px-4 py-2 rounded-lg border border-amber-300 focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option value="" disabled selected>Select a dojo</option>
                    @foreach($dojos as $dojo)
                        <option value={{$dojo->id}} {{$dojo->id==old('dojo_id')?'selected':''}}>{{$dojo->name}}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full bg-red-500 text-white font-bold py-3 rounded-full shadow-lg hover:bg-amber-300 hover:text-gray-900 transition duration-300 text-xl">Create Ninja</button>
            @if($errors->any())
                <ul class="px-4 py-2 bg-red-100 mt-3">
                    @foreach($errors->all() as $error)
                        <li class="my-2 text-red-500">{{$error}}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    </div>
</x-layout>
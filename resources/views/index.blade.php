@extends('layout.app')
@section('content')
    <div class="flex items-center ">
        <!-- <div class="m-5">Nombre</div> -->
        <div class="h-5 w-40 bg-green-500 flex items-center justify-center rounded p-4 text-white m-2 p-4 shadow-md font-bold">Ajouter<i
                class="fas fa-plus m-5"></i></div>
    </div>
    <h1 class="text-pink-500 text-center text-xl font-bold m-5">LISTE DES ETUDIANTS</h1>
    <div class="flex justify-center mt-10">

        <table class="font-sans text-center border border-gray-100 w-310 shadow-lg ">

            <tr class="bg-gray-100 text-gray-700 h-10">
                <th class=" p-2">Nom</th>
                <th class=" p-2">Prénom</th>
                <th class=" p-2">Email</th>
                <th class=" p-2">Modifier</th>
                <th class=" p-2">Supprimer</th>
            </tr>

            <tr class="p-5"> 
                <td class=" p-2">Rakoto</td>
                <td class=" p-2">Tantely</td>
                <td class=" p-2">tantely@gmail.com</td>

                <td class=" p-2">
                    <button class="bg-yellow-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Modifier
                    </button>
                </td>

                <td class=" p-2">
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Supprimer
                    </button>
                </td>
            </tr>
            
            <tr>
                <td class=" p-2">Rakoto</td>
                <td class=" p-2">Tantely</td>
                <td class=" p-2">tantely@gmail.com</td>

                <td class=" p-2">
                    <button class="bg-yellow-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Modifier
                    </button>
                </td>

                <td class=" p-2">
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Supprimer
                    </button>
                </td>
            </tr>
            <tr>
                <td class=" p-2">Rakoto</td>
                <td class=" p-2">Tantely</td>
                <td class=" p-2">tantely@gmail.com</td>

                <td class=" p-2">
                    <button class="bg-yellow-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Modifier
                    </button>
                </td>

                <td class=" p-2">
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:translate-y-1 transition duration-300 cursor-pointer font-bold">
                        Supprimer
                    </button>
                </td>
            </tr>
            <tr>
                <td class=" p-2">Rakoto</td>
                <td class=" p-2">Tantely</td>
                <td class=" p-2">tantely@gmail.com</td>

                <td class=" p-2">
                    <button class="bg-yellow-500 text-white px-2 py-1 rounded">
                        Modifier
                    </button>
                </td>

                <td class=" p-2">
                    <button class="bg-red-500 text-white px-2 py-1 rounded">
                        Supprimer
                    </button>
                </td>
            </tr>


        </table>

    </div>
@endsection
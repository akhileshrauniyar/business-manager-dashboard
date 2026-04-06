<!DOCTYPE html>
<html lang="en">

<head>
    <title>Business Data Import</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-md">

        <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">
            Import Business Data
        </h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="/import" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <input type="file" name="file"
                    class="w-full border border-gray-300 rounded-lg p-2 file:bg-blue-500 file:text-white file:border-0 file:px-4 file:py-2 file:rounded file:cursor-pointer hover:file:bg-blue-600">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                Upload File
            </button>
        </form>

        <div class="flex justify-between mt-6">
            <a href="/duplicates"
                class="text-sm bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                View Duplicates
            </a>

            <a href="/report" class="text-sm bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                View Report
            </a>
        </div>

    </div>

</body>

</html>
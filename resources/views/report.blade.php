<!DOCTYPE html>
<html lang="en">

<head>
    <title>Business Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-6xl mx-auto">

        <h2 class="text-3xl font-bold text-gray-800 mb-8">
            Business Reports Dashboard
        </h2>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-500">Total Listings</p>
                <h3 class="text-2xl font-bold text-blue-600">{{ $total }}</h3>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-500">Unique Listings</p>
                <h3 class="text-2xl font-bold text-green-600">{{ $unique }}</h3>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-500">Duplicate Listings</p>
                <h3 class="text-2xl font-bold text-red-600">{{ $duplicate }}</h3>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-500">Incomplete Listings</p>
                <h3 class="text-2xl font-bold text-yellow-500">{{ $incomplete }}</h3>
            </div>

        </div>


        <!-- City Wise -->
        <div class="bg-white shadow-lg rounded-xl p-6 mb-8">
            <h3 class="text-xl font-semibold mb-4">City Wise Listings</h3>

            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="text-left px-4 py-2">City</th>
                        <th class="text-left px-4 py-2">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($cityWise as $c)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $c->city }}</td>
                            <td class="px-4 py-2 font-semibold">{{ $c->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        <!-- Category + City -->
        <div class="bg-white shadow-lg rounded-xl p-6 mb-8">
            <h3 class="text-xl font-semibold mb-4">Category + City</h3>

            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="text-left px-4 py-2">Category</th>
                        <th class="text-left px-4 py-2">City</th>
                        <th class="text-left px-4 py-2">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categoryCity as $c)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $c->category }}</td>
                            <td class="px-4 py-2">{{ $c->city }}</td>
                            <td class="px-4 py-2 font-semibold">{{ $c->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        <!-- Category + Area -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h3 class="text-xl font-semibold mb-4">Category + Area</h3>

            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="text-left px-4 py-2">Category</th>
                        <th class="text-left px-4 py-2">Area</th>
                        <th class="text-left px-4 py-2">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categoryArea as $c)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $c->category }}</td>
                            <td class="px-4 py-2">{{ $c->area }}</td>
                            <td class="px-4 py-2 font-semibold">{{ $c->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Duplicate Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-xl p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Duplicate Business Records
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Business</th>
                        <th class="px-6 py-3 text-left">Area</th>
                        <th class="px-6 py-3 text-left">City</th>
                        <th class="px-6 py-3 text-center">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @foreach($duplicates as $d)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3">{{ $d->business_name }}</td>
                            <td class="px-6 py-3">{{ $d->area }}</td>
                            <td class="px-6 py-3">{{ $d->city }}</td>
                            <td class="px-6 py-3 text-center font-semibold text-red-500">
                                {{ $d->total }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

        <div class="mt-6 gap-2 flex justify-end">
            <a href="/merge"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                Merge Duplicates
            </a>
            <a href="/report"
                class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                View Report
            </a>
        </div>

    </div>

</body>

</html>
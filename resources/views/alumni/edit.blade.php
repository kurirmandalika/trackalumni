<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-10 px-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <a href="{{ url()->previous() }}" class="text-sm text-gray-500 hover:text-black">
            ← Kembali
        </a>

        <h2 class="text-xl font-semibold">Edit Alumni</h2>

        <div></div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="hidden fixed top-5 right-5 px-4 py-2 rounded-lg text-white"></div>

    <!-- CARD -->
    <div class="bg-white p-8 rounded-2xl border shadow-sm">

        <form id="editForm">

            <div class="grid grid-cols-2 gap-6">

                <div class="col-span-2">
                    <label class="text-sm text-gray-500">Nama</label>
                    <input type="text" name="nama"
                        value="{{ $data['nama'] }}"
                        class="w-full mt-1 border px-4 py-2 rounded-lg">
                </div>

                <div>
                    <label class="text-sm text-gray-500">NIM</label>
                    <input type="text" name="nim"
                        value="{{ $data['nim'] }}"
                        class="w-full mt-1 border px-4 py-2 rounded-lg">
                </div>

                <div>
                    <label class="text-sm text-gray-500">Prodi</label>
                    <input type="text" name="prodi"
                        value="{{ $data['prodi'] }}"
                        class="w-full mt-1 border px-4 py-2 rounded-lg">
                </div>

                <div class="col-span-2">
                    <label class="text-sm text-gray-500">Status Tracking</label>

                    <select name="status_tracking"
                        class="w-full mt-1 border px-4 py-2 rounded-lg">

                        <option value="Belum Dilacak"
                            {{ str_contains(strtolower($data['status_tracking']), 'belum') ? 'selected' : '' }}>
                            Belum Dilacak
                        </option>

                        <option value="Sudah Dilacak"
                            {{ str_contains(strtolower($data['status_tracking']), 'sudah') ? 'selected' : '' }}>
                            Sudah Dilacak
                        </option>

                    </select>
                </div>

            </div>

            <div class="mt-6 flex justify-end gap-3">

                <a href="/dashboard"
                   class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-200">
                   Batal
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-black text-white rounded-lg text-sm">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById('editForm');
    const toast = document.getElementById('toast');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        try {
            const res = await fetch('/alumni/{{ $data['id'] }}/update', {
    method: 'PATCH',
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: new URLSearchParams(formData)
});

            const result = await res.json();

            if (result.success) {
                showToast(result.message, true);

                setTimeout(() => {
                    window.location.href = '/dashboard';
                }, 1200);

            } else {
                showToast(result.message || 'Gagal update', false);
            }

        } catch (err) {
            console.error(err);
            showToast('Error koneksi', false);
        }
    });

    function showToast(message, success) {
        toast.innerText = message;

        toast.className =
            "fixed top-5 right-5 px-4 py-2 rounded-lg text-white " +
            (success ? "bg-black" : "bg-red-500");

        toast.classList.remove("hidden");

        setTimeout(() => {
            toast.classList.add("hidden");
        }, 2000);
    }

});
</script>

</body>
</html>
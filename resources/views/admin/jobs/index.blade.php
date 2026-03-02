@extends('layouts.admin')

@section('title', 'İş Fırsatları')
@section('page-title', 'İş Fırsatları Yönetimi')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">İş İlanları</h2>
        <a href="{{ route('admin.jobs.create') }}" class="btn-primary">
            + Yeni İlan Ekle
        </a>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Şirket
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasyon
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($jobs as $job)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $job->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $job->company }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $job->location }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($job->is_active)
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Pasif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('admin.jobs.edit', $job) }}"
                                    class="text-indigo-600 hover:text-indigo-900">Düzenle</a>
                                <button type="button" onclick="deleteJob({{ $job->id }})"
                                    class="text-red-600 hover:text-red-900 font-medium">
                                    Sil
                                </button>
                                <form id="delete-job-{{ $job->id }}" action="{{ route('admin.jobs.destroy', $job) }}"
                                    method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Hiç iş ilanı
                                bulunamadı.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jobs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>

    <script>
        function deleteJob(id) {
            if (confirm('Bu iş ilanını silmek istediğinize emin misiniz?')) {
                document.getElementById('delete-job-' + id).submit();
            }
        }
    </script>
@endsection
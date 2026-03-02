@extends('layouts.admin')

@section('title', 'Duyurular')
@section('page-title', 'Duyurular Yönetimi')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Duyuru Listesi</h2>
        <a href="{{ route('admin.announcements.create') }}" class="btn-primary">
            + Yeni Duyuru Ekle
        </a>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık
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
                    @forelse($announcements as $announcement)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $announcement->created_at->format('d.m.Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $announcement->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($announcement->is_active)
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Yayında</span>
                                @else
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Taslak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                    class="text-indigo-600 hover:text-indigo-900">Düzenle</a>
                                <button type="button" onclick="deleteAnnouncement({{ $announcement->id }})"
                                    class="text-red-600 hover:text-red-900 font-medium">
                                    Sil
                                </button>
                                <form id="delete-announcement-{{ $announcement->id }}"
                                    action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                                    style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Hiç duyuru
                                bulunamadı.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($announcements->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>

    <script>
        function deleteAnnouncement(id) {
            if (confirm('Bu duyuruyu silmek istediğinize emin misiniz?')) {
                document.getElementById('delete-announcement-' + id).submit();
            }
        }
    </script>
@endsection
<x-layouts.admin title="Ubah program studi">
    <x-admin.study-program-form :action="route('admin.study-programs.update', $studyProgram)" :program="$studyProgram" />
</x-layouts.admin>

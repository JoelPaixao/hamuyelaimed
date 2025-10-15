<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TypeCategory;
use Illuminate\Support\Facades\Auth;

class TypeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // This method can be used to return a list of type categories.
        $typeCategories = TypeCategory::orderByDesc('id')->get();

        $admin = Auth::user();
       $notifications = auth()->user()->notifications()->latest()->get();

// Adiciona o usuário autor de cada notificação
$notifications->each(function ($notif) {
    if (isset($notif->data['user_id'])) {
        $notif->user = User::find($notif->data['user_id']);
    } else {
        $notif->user = null;
    }
});          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();


        return view('_admin.typeCategories.list.index', compact(
            'typeCategories',
            'notifications',
            'unreadNotifications',
            'unreadCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // This method can be used to return a view for creating a new type category.

        $admin = Auth::user();
       $notifications = auth()->user()->notifications()->latest()->get();

// Adiciona o usuário autor de cada notificação
$notifications->each(function ($notif) {
    if (isset($notif->data['user_id'])) {
        $notif->user = User::find($notif->data['user_id']);
    } else {
        $notif->user = null;
    }
});          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();


        return view('_admin.typeCategories.create.index', compact(
            'notifications',
            'unreadNotifications',
            'unreadCount'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            /* 'slug' => 'required|string|max:255|unique:type_categories,slug', */
            /* 'type' => 'required|string|max:50', */
            /* 'status' => 'required|in:active,inactive', */
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'O nome é obrigátorio.',
            /* 'slug.required' => 'O Slug é obrigátorio.', */
            /* 'slug.unique' => 'O Slug deve ser unico.', */
            /* 'type.required' => 'O tipo é obrigátorio.', */
            /* 'status.required' => 'Obrigátorio seleciona um status.', */
            'description.max' => 'O campo descrição não pode ter mais de 1000 caracteres.',
        ]);

        TypeCategory::create([
            'name' => $request->name,
            /* 'slug' => $request->slug, */
            /* 'type' => $request->type, */
            /* 'status' => $request->status === 'active' ? 'active' : 'inactive', */
            'description' => $request->description,
        ]);

        return redirect()->route('admin.typeCategories.index')->with('success', 'Tipo de categoria criado com sucesso!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(typeCategory $typeCategory)
    {
        //
        // This method can be used to show a specific type category.

        $admin = Auth::user();
       $notifications = auth()->user()->notifications()->latest()->get();

// Adiciona o usuário autor de cada notificação
$notifications->each(function ($notif) {
    if (isset($notif->data['user_id'])) {
        $notif->user = User::find($notif->data['user_id']);
    } else {
        $notif->user = null;
    }
});          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();


        return view('_admin.typeCategories.details.index', ['typeCategory' => $typeCategory], compact(
            'notifications',
            'unreadNotifications',
            'unreadCount'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeCategory $typeCategory)
    {
        //
        // This method can be used to return a view for editing a specific type category.

        $admin = Auth::user();
       $notifications = auth()->user()->notifications()->latest()->get();

// Adiciona o usuário autor de cada notificação
$notifications->each(function ($notif) {
    if (isset($notif->data['user_id'])) {
        $notif->user = User::find($notif->data['user_id']);
    } else {
        $notif->user = null;
    }
});          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();


        return view('_admin.typeCategories.edit.index', ['typeCategory' => $typeCategory], compact(
            'notifications',
            'unreadNotifications',
            'unreadCount'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TypeCategory $typeCategory)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            /* 'slug' => 'required|string|max:255|unique:type_categories,slug,' . $typeCategory->id, */
            /* 'type' => 'required|string|max:50', */
            /* 'status' => 'required|in:active,inactive', */
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'O nome é obrigátorio.',
            /* 'slug.required' => 'O Slug é obrigátorio.', */
            /* 'slug.unique' => 'O Slug deve ser unico.', */
            /* 'type.required' => 'O tipo é obrigátorio.', */
            /* 'status.required' => 'Obrigátorio seleciona um status.', */
            'description.max' => 'O campo descrição não pode ter mais de 1000 caracteres.',
        ]);

        $typeCategory->update([
            'name' => $request->name,
            /* 'slug' => $request->slug, */
            /* 'type' => $request->type, */
            /* 'status' => $request->status === 'active' ? 'active' : 'inactive', */
            'description' => $request->description,
        ]);

        return redirect()->route('admin.typeCategories.index')->with('success', 'Tipo de categoria atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeCategory $typeCategory)
    {
        //
        $typeCategory->delete();
        return redirect()->route('admin.typeCategories.index')->with('success', 'Tipo de categoria excluído com sucesso!');
    }
}

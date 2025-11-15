<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ParentStoreRequest;
use App\Http\Requests\User\ParentUpdateRequest;
use App\Models\ParentModel;
use App\Services\UserManagement\UserManagementServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ParentController extends Controller
{
    public function __construct(private UserManagementServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ParentModel::query()
                ->join('users', 'users.id', '=', 'parents.user_id')
                ->select('parents.*', 'users.name as name', 'users.username as username');
            return DataTables::of($query)
                ->editColumn('name', fn($row) => $row->name)
                ->editColumn('username', fn($row) => $row->username)
                ->filterColumn('name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(users.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('username', function ($q, $keyword) {
                    $q->whereRaw('LOWER(users.username) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->addColumn('actions', function ($row) {
                    return view('admin.users.partials.actions', [
                        'editUrl' => route('admin.parents.edit', $row->id),
                        'deleteUrl' => route('admin.parents.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.users.parents.index');
    }

    public function create()
    {
        return view('admin.users.parents.create');
    }

    public function store(ParentStoreRequest $request)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ];
        $parentData = $request->safe()->only(['phone_number', 'address', 'occupation']);
        $this->service->createParent($userData, $parentData);

        return redirect()->route('admin.parents.index')->with('success', 'Orang tua berhasil ditambahkan.');
    }

    public function edit(ParentModel $parent)
    {
        $parent->load('user');
        return view('admin.users.parents.edit', compact('parent'));
    }

    public function update(ParentUpdateRequest $request, ParentModel $parent)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = $validated['password'];
        }
        $parentData = $request->safe()->only(['phone_number', 'address', 'occupation']);
        $this->service->updateParent($parent, $userData, $parentData);

        return redirect()->route('admin.parents.index')->with('success', 'Data orang tua berhasil diperbarui.');
    }

    public function destroy(ParentModel $parent)
    {
        $this->service->deleteParent($parent);
        return back()->with('success', 'Orang tua berhasil dihapus.');
    }
}

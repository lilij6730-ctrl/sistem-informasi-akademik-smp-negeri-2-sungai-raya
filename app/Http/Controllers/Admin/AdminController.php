<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AdminUserStoreRequest;
use App\Http\Requests\User\AdminUserUpdateRequest;
use App\Models\User;
use App\Services\UserManagement\UserManagementServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    public function __construct(private UserManagementServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::query()->where('role', User::ROLE_ADMIN);
            return DataTables::of($query)
                ->addColumn('actions', function ($row) {
                    return view('admin.users.partials.actions', [
                        'editUrl' => route('admin.admins.edit', $row->id),
                        'deleteUrl' => route('admin.admins.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.users.admins.index');
    }

    public function create()
    {
        return view('admin.users.admins.create');
    }

    public function store(AdminUserStoreRequest $request)
    {
        $data = $request->validated();
        $this->service->createAdmin($data);
        return redirect()->route('admin.admins.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(User $admin)
    {
        return view('admin.users.admins.edit', compact('admin'));
    }

    public function update(AdminUserUpdateRequest $request, User $admin)
    {
        $data = $request->validated();
        if (empty($data['password'])) unset($data['password']);
        $this->service->updateAdmin($admin, $data);
        return redirect()->route('admin.admins.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(User $admin)
    {
        $this->service->deleteAdmin($admin);
        return back()->with('success', 'Admin berhasil dihapus.');
    }
}

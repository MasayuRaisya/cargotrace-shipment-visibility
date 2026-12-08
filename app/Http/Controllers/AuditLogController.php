<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Administrator yang dapat melihat Audit Logs.');
        }

        $logs = AuditLog::with('user')->latest()->paginate(15);

        return view('audit-logs.index', compact('logs'));
    }
}
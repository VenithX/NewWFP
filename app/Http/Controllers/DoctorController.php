<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Specialization;
use Illuminate\Http\Request;
use App\Models\DoctorProfile;
use App\Models\Service;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'doctor')
            ->with(['doctorProfile.specialization', 'doctorProfile.services']);

        if ($request->filled('specialization')) {
            $query->whereHas('doctorProfile', function ($q) use ($request) {
                $q->where('specialization_id', $request->specialization);
            });
        }

        $doctors = $query->orderBy('name')->paginate(10);
        $specializations = Specialization::orderBy('name')->get();
        $services = Service::orderBy('service_name')->get();

        return view('doctor.index', compact('doctors', 'specializations', 'services'));
    }

    public function store(Request $request)
    {
        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->role     = 'doctor';
        $user->save();

        $profile = DoctorProfile::create([
            'user_id'           => $user->id,
            'specialization_id' => $request->specialization_id,
            'experience_years'  => $request->experience_years,
            'str_number'        => $request->str_number,
        ]);

        if ($request->service_ids) {
            $profile->services()->sync($request->service_ids);
        }

        return redirect()->route('listDoctor')->with('success', 'Doctor added!');
    }

    public function show(User $doctor)
    {
        $doctor->load([
            'doctorProfile.specialization',
            'schedules',
            'doctorAppointments' => function ($q) {
                $q->with('member')->latest()->take(10);
            }
        ]);

        $doctor->loadCount([
            'doctorAppointments as total_appointments',
            'doctorAppointments as completed_appointments' => function ($q) {
                $q->where('status', 'completed');
            },
            'doctorAppointments as pending_appointments' => function ($q) {
                $q->where('status', 'pending');
            }
        ]);

        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(User $doctor) {}

    public function update(Request $request, User $doctor)
    {
        $doctor->name  = $request->name;
        $doctor->email = $request->email;

        if ($request->hasFile('avatar')) {
            if ($doctor->avatar) {
                $path = storage_path('app/public/' . $doctor->avatar);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $file = $request->file('avatar');
            $filename = 'doctor-' . $doctor->id . '.' . $file->extension();
            $file->move(public_path('storage/img/profiles/'), $filename);
            $doctor->avatar = 'img/profiles/' . $filename;
        }

        $doctor->save();

        $profile = DoctorProfile::where('user_id', $doctor->id)->first();
        $profile->specialization_id = $request->specialization_id;
        $profile->experience_years  = $request->experience_years;
        $profile->str_number        = $request->str_number;
        $profile->save();
        $profile->services()->sync($request->service_ids ?? []);

        return redirect()->route('listDoctor')->with('success', 'Doctor updated!');
    }

    public function destroy(User $doctor) {}

    public function deleteData(Request $request)
    {
        $user = User::find($request->id);
        $user->delete();
        return response()->json(['status' => 'oke', 'msg' => 'Doctor deleted!'], 200);
    }

    public function getEditForm(Request $request)
    {
        $doctor = User::with(['doctorProfile.specialization', 'doctorProfile.services'])->find($request->id);
        $specializations = Specialization::orderBy('name')->get();
        $services = Service::orderBy('service_name')->get();
        return response()->json([
            'status' => 'oke',
            'msg' => view('doctor.getEditForm', compact('doctor', 'specializations', 'services'))->render()
        ], 200);
    }

    public function indexMember(Request $request)
    {
        $query = User::where('role', 'doctor')
            ->with(['doctorProfile.specialization', 'doctorProfile.services']);

        if ($request->filled('specialization')) {
            $query->whereHas('doctorProfile', function ($q) use ($request) {
                $q->where('specialization_id', $request->specialization);
            });
        }

        $perPage = $request->get('per_page', 10);
        $doctors = $query->orderBy('name')->paginate($perPage);
        $specializations = Specialization::orderBy('name')->get();

        return view('member.listDoctor', compact('doctors', 'specializations'));
    }

    public function indexPublic(Request $request)
    {
        $query = User::where('role', 'doctor')
            ->with(['doctorProfile.specialization', 'doctorProfile.services']);

        if ($request->filled('specialization')) {
            $query->whereHas('doctorProfile', function ($q) use ($request) {
                $q->where('specialization_id', $request->specialization);
            });
        }

        $perPage = $request->get('per_page', 10);
        $doctors = $query->orderBy('name')->paginate($perPage);
        $specializations = Specialization::orderBy('name')->get();

        return view('home.listDoctor', compact('doctors', 'specializations'));
    }


    public function schedules(User $doctor)
    {
        $schedules = $doctor->schedules()->orderBy('day_of_week')->orderBy('start_time')->get();

        return view('admin.doctors.schedules', compact('doctor', 'schedules'));
    }

    public function dashboard()
    {
        $doctorId = Auth::id();

        $pending = Appointment::where('doctor_id', $doctorId)->where('status', 'pending')->count();
        $confirmed = Appointment::where('doctor_id', $doctorId)->where('status', 'confirmed')->count();
        $completed = Appointment::where('doctor_id', $doctorId)->where('status', 'completed')->count();
        $cancelled = Appointment::where('doctor_id', $doctorId)->where('status', 'cancelled')->count();

        $activePatients = Appointment::where('doctor_id', $doctorId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->distinct('member_id')
            ->count('member_id');

        $statusChart = [
            'Pending' => $pending,
            'Confirmed' => $confirmed,
            'Completed' => $completed,
            'Cancelled' => $cancelled,
        ];

        $monthlyChart = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyChart[] = [
                'month' => Carbon::create()->month($i)->format('M'),
                'count' => Appointment::where('doctor_id', $doctorId)
                    ->whereYear('appointment_date', now()->year)
                    ->whereMonth('appointment_date', $i)
                    ->count()
            ];
        }

        $serviceChart = Appointment::selectRaw('service_id, COUNT(*) as total')
            ->with('service')
            ->where('doctor_id', $doctorId)
            ->groupBy('service_id')
            ->get();

        $todayAppointments = Appointment::with(['member', 'service'])
            ->where('doctor_id', $doctorId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $recentAppointments = Appointment::with(['member', 'service'])
            ->where('doctor_id', $doctorId)
            ->latest('appointment_date')
            ->take(5)
            ->get();

        $total = Appointment::where('doctor_id', $doctorId)->count();

        return view('doctor.dashboard', compact(
            'pending',
            'confirmed',
            'completed',
            'activePatients',
            'total',
            'cancelled',
            'statusChart',
            'monthlyChart',
            'serviceChart',
            'todayAppointments',
            'recentAppointments'
        ));
    }
}

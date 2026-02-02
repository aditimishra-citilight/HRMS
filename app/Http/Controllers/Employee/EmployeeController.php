<?php

namespace App\Http\Controllers\Employee;

use App\Model\EmployeeEducationQualification;

use App\Http\Requests\EmployeeRequest;

use App\Repositories\EmployeeRepository;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;

use App\Model\EmployeeExperience;

use Illuminate\Http\Request;

use App\Model\HourlySalary;

use App\Model\Department;

use App\Model\Designation;

use App\Model\WorkShift;

use App\Model\PayGrade;

use App\Model\Employee;

use App\Model\Branch;

use App\Model\Role;
use App\Model\CompanyMaster;



use App\User;


class EmployeeController extends Controller
{

    protected $employeeRepositories;

    public function __construct(EmployeeRepository $employeeRepositories){
        $this->employeeRepositories = $employeeRepositories;
    }


    public function index(Request $request){
        $departmentList     = Department::get();
        $designationList    = Designation::get();
        $roleList           = Role::get();
		
        $results = Employee::with(['userName'=>function($q){
                        $q->with('role');
                    },'department','designation','branch','payGrade','supervisor','hourlySalaries'])
                    ->where('company_id',session('logged_session_data.company_id'))
                    ->orderBy('employee_id','DESC')->get();

        if (request()->ajax()) 
		{
            if($request->role_id !='') {
                $results = Employee::whereHas('userName', function($q) use($request){
                    $q->with('role')->where('role_id', $request->role_id);
                })->with('department', 'designation', 'branch', 'payGrade', 'supervisor', 'hourlySalaries')
                ->where('company_id',session('logged_session_data.company_id'))
                ->orderBy('employee_id', 'DESC');
            }else{
                $results = Employee::with(['userName' => function ($q) {
                    $q->with('role');
                }, 'department', 'designation', 'branch', 'payGrade', 'supervisor', 'hourlySalaries'])
                ->where('company_id',session('logged_session_data.company_id'))
                ->orderBy('employee_id', 'DESC');
            }
			
            if($request->department_id !=''){
                $results->where('department_id',$request->department_id);
            }

            if($request->designation_id !=''){
                $results->where('designation_id',$request->designation_id);
            }

            if($request->employee_name !=''){
                $results->where(function($query) use ($request) {
                        $query->where('first_name', 'like','%' . $request->employee_name . '%')
                              ->orWhere('last_name', 'like','%' . $request->employee_name . '%');
                });
            }

            $results = $results->paginate(10);
            return   View('admin.employee.employee.pagination', compact('results'))->render();
        }

        return view('admin.employee.employee.index',['results' =>$results,'departmentList' => $departmentList,'designationList'=>$designationList,'roleList'=>$roleList]);
    }


    public function create(){
        $userList           = User::where('status',1)->where('company_id',session('logged_session_data.company_id'))->get();
        $company           = CompanyMaster::where('status',1)->where('company_id',session('logged_session_data.company_id'))->first();
        $roleList           =  Role::where('role_id', '!=',1) ->orderBy('role_name','asc')->get();
        $departmentList     = Department::where('company_id',session('logged_session_data.company_id'))->get();
        $designationList    = Designation::where('company_id',session('logged_session_data.company_id'))->get();
        $branchList         = Branch::where('company_id',session('logged_session_data.company_id'))->get();
        $workShiftList      = WorkShift::where('company_id',session('logged_session_data.company_id'))->get();
        $supervisorList     = Employee::where('status',1)->where('company_id',session('logged_session_data.company_id'))->get();
        $payGradeList       = PayGrade::all();
        $hourlyPayGradeList = HourlySalary::all();
        $results = Employee::orderBy('employee_id', 'DESC')->first();
        $countemp = DB::table('employee')->where('company_id',session('logged_session_data.company_id'))->count();
    
        $finger_id= $results->finger_id+1;
        $data = [
            'userList'          => $userList,
            'company'          =>$company,
            'roleList'          => $roleList,
            'departmentList'    => $departmentList,
            'designationList'   => $designationList,
            'branchList'        => $branchList,
            'supervisorList'    => $supervisorList,
            'workShiftList'     => $workShiftList,
            'payGradeList'      => $payGradeList,
            'hourlyPayGradeList'=> $hourlyPayGradeList,
            'finger_id'        =>  $finger_id
        ];
     /* ************************* New addition on 3 july 2023 */
        if( $company->employee_limit!='0'){    
                if( $countemp>=$company->employee_limit)
                {
                    return redirect('employee')->with('error', 'Employee addition limit reached, Please contact to system administrator for more information');
                }
        }
             /* ************************* New addition on 3 july 2023 */
        return view('admin.employee.employee.addEmployee',$data);
    }


    public function store(EmployeeRequest $request){
        $photo = $request->file('photo');
        if($photo){
            $imgName = md5(str_random(30).time().'_'.$request->file('photo')).'.'.$request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move('uploads/employeePhoto/',$imgName);
            $employeePhoto['photo'] = $imgName;
        }
        $employeeDataFormat  = $this->employeeRepositories->makeEmployeePersonalInformationDataFormat($request->all());
        if(isset($employeePhoto)){
            $employeeData = $employeeDataFormat + $employeePhoto;
        }else{
            $employeeData = $employeeDataFormat;
        }

        try{
            DB::beginTransaction();

                $employeeAccountDataFormat  = $this->employeeRepositories->makeEmployeeAccountDataFormat($request->all());
                $employeeAccountDataFormat['company_id'] = session('logged_session_data.company_id');
                $employeeAccountDataFormat['user_name']=$employeeAccountDataFormat['user_name'].$request->company;
                $parentData = User::create($employeeAccountDataFormat);

                $employeeData['user_id'] = $parentData->user_id;
                $employeeData['company_id'] = session('logged_session_data.company_id');
                
                $childData = Employee::create($employeeData);

                $employeeEducationData  = $this->employeeRepositories->makeEmployeeEducationDataFormat($request->all(),$childData->employee_id);
                if(count($employeeEducationData) > 0) {
                    EmployeeEducationQualification::insert($employeeEducationData);
                }

                $employeeExperienceData  = $this->employeeRepositories->makeEmployeeExperienceDataFormat($request->all(),$childData->employee_id);
                if(count($employeeExperienceData) > 0) {
                    EmployeeExperience::insert($employeeExperienceData);
                }

            DB::commit();
            $bug = 0;
        }
        catch(\Exception $e){
            return $e;
            DB::rollback();
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            return redirect('employee')->with('success', 'Employee information successfully saved.');
        }else {
            return redirect('employee')->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function edit($id){
        $userList           = User::where('status',1)->where('company_id',session('logged_session_data.company_id'))->get();
        $company           = CompanyMaster::where('status',1)->where('company_id',session('logged_session_data.company_id'))->first();
        $roleList          = Role::where('role_id', '!=',1) ->orderBy('role_name','asc')->get();
        $departmentList     = Department::where('company_id',session('logged_session_data.company_id'))->get();
        $designationList    = Designation::where('company_id',session('logged_session_data.company_id'))->get();
        $branchList         = Branch::where('company_id',session('logged_session_data.company_id'))->get();
        $supervisorList     = Employee::where('status',1)->where('company_id',session('logged_session_data.company_id'))->get();
        $editModeData       = Employee::findOrFail($id);
        $workShiftList      = WorkShift::where('company_id',session('logged_session_data.company_id'))->get();
        $payGradeList       = PayGrade::all();
        $hourlyPayGradeList = HourlySalary::all();

        $employeeAccountEditModeData        = User::where('user_id',$editModeData->user_id)->first();
        $educationQualificationEditModeData = EmployeeEducationQualification::where('employee_id',$id)->get();
        $experienceEditModeData             = EmployeeExperience::where('employee_id',$id)->get();
       // var_dump(  $company  );
        $data = [
            'userList'          =>$userList,
            'company'          =>$company,
            'roleList'          =>$roleList,
            'departmentList'    =>$departmentList,
            'designationList'   =>$designationList,
            'branchList'        =>$branchList,
            'supervisorList'    =>$supervisorList,
            'workShiftList'     =>$workShiftList,
            'payGradeList'      =>$payGradeList,
            'editModeData'      =>$editModeData,
            'hourlyPayGradeList'=> $hourlyPayGradeList,
            'employeeAccountEditModeData'         =>$employeeAccountEditModeData,
            'educationQualificationEditModeData'  =>$educationQualificationEditModeData,
            'experienceEditModeData'              =>$experienceEditModeData,
        ];

        return view('admin.employee.employee.editEmployee',$data);

    }


    public function update(EmployeeRequest $request,$id){
        $employee = Employee::findOrFail($id);
        $photo = $request->file('photo');
        if($photo){
            $imgName = md5(str_random(30).time().'_'.$request->file('photo')).'.'.$request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move('uploads/employeePhoto/',$imgName);
            if(file_exists('uploads/employeePhoto/'.$employee->photo) AND !empty($employee->photo)){
                unlink('uploads/employeePhoto/'.$employee->photo);
            }
            $employeePhoto['photo'] = $imgName;
        }
        $employeeDataFormat  = $this->employeeRepositories->makeEmployeePersonalInformationDataFormat($request->all());
        if(isset($employeePhoto)){
            $employeeData = $employeeDataFormat + $employeePhoto;
        }else{
            $employeeData = $employeeDataFormat;
        }

        try{
            DB::beginTransaction();
            
            $employeeAccountDataFormat  = $this->employeeRepositories->makeEmployeeAccountDataFormat($request->all(),'update');
            $employeeAccountDataFormat['user_name']=$employeeAccountDataFormat['user_name'].$request->company;
            User::where('user_id',$employee->user_id)->update($employeeAccountDataFormat);

            // Update Personal Information
            $employee->update($employeeData);

            // Delete education qualification
            EmployeeEducationQualification::whereIn('employee_education_qualification_id', explode(',',$request->delete_education_qualifications_cid))->delete();

            // Update Education Qualification
            $employeeEducationData  = $this->employeeRepositories->makeEmployeeEducationDataFormat($request->all(),$id,'update');
            foreach ($employeeEducationData as $educationValue){
                $cid = $educationValue['educationQualification_cid'];
                unset($educationValue['educationQualification_cid']);
                if($cid != ""){
                    EmployeeEducationQualification::where('employee_education_qualification_id', $cid)->update($educationValue);
                }else{
                    $educationValue['employee_id'] = $id;
                    EmployeeEducationQualification::create($educationValue);
                }
            }

            // Delete experience
            EmployeeExperience::whereIn('employee_experience_id', explode(',',$request->delete_experiences_cid))->delete();

            // Update Education Qualification
            $employeeExperienceData  = $this->employeeRepositories->makeEmployeeExperienceDataFormat($request->all(),$id,'update');
            if(count($employeeExperienceData) > 0) {
                foreach ($employeeExperienceData as $experienceValue){
                    $cid = $experienceValue['employeeExperience_cid'];
                    unset($experienceValue['employeeExperience_cid']);
                    if($cid != ""){
                        EmployeeExperience::where('employee_experience_id', $cid)->update($experienceValue);
                    }else{
                        $experienceValue['employee_id'] = $id;
                        EmployeeExperience::create($experienceValue);
                    }
                }
            }
            DB::commit();
            $bug = 0;
        }
        catch(\Exception $e){
            DB::rollback();
            var_dump($e);exit;
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            return redirect()->back()->with('success', 'Employee information successfully updated.');
        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function show($id){

        $employeeInfo       = Employee::where('employee.employee_id',$id)->first();
        $employeeExperience = EmployeeExperience::where('employee_id',$id)->get();
        $employeeEducation  = EmployeeEducationQualification::where('employee_id',$id)->get();

        return view('admin.user.user.profile',['employeeInfo'=>$employeeInfo,'employeeExperience'=>$employeeExperience,'employeeEducation'=>$employeeEducation]);
    }
 

    public function destroy($id){
        try{
            DB::beginTransaction();
                $data = Employee::FindOrFail($id);
                if (!is_null($data->photo))
                {
                    if(file_exists('uploads/employeePhoto/'.$data->photo) AND !empty($data->photo))
                    {
                        unlink('uploads/employeePhoto/'.$data->photo);
                    }
                }
                $result = $data->delete();
                if($result) {
                    DB::table('user')->where('user_id',$data->user_id)->delete();
                    DB::table('employee_education_qualification')->where('employee_id',$data->employee_id)->delete();
                    DB::table('employee_experience')->where('employee_id',$data->employee_id)->delete();
                    DB::table('employee_attendnance')->where('finger_print_id',$data->finger_id)->delete();
                    DB::table('employee_award')->where('employee_id',$data->employee_id)->delete();  

                    DB::table('employee_bonus')->where('employee_id',$data->employee_id)->delete();            

                    DB::table('promotion')->where('employee_id',$data->employee_id)->delete();

                    DB::table('salary_details')->where('employee_id',$data->employee_id)->delete();

                    DB::table('trainin_info')->where('employee_id',$data->employee_id)->delete(); 

                    DB::table('warning')->where('warning_to',$data->employee_id)->delete();

                    DB::table('leave_application')->where('employee_id',$data->employee_id)->delete();  

                    DB::table('employee_performance')->where('employee_id',$data->employee_id)->delete();

                    DB::table('termination')->where('terminate_to',$data->employee_id)->delete();

                }
            DB::commit();
            $bug = 0;
        }
        catch(\Exception $e){
            DB::rollback();
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            echo "success";
        }elseif ($bug == 1451) {
            echo 'hasForeignKey';
        } else {
            echo 'error';
        }
    }

}

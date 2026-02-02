<?php

	use Illuminate\Support\Facades\DB;
	use Illuminate\Support\Facades\Log;
	use Illuminate\Database\QueryException;

	/**
	 * Safely call a stored procedure with error handling
	 * Returns empty array if procedure doesn't exist or fails
	 */
	function safeCallStoredProcedure($procedureName, $params = [])
	{
		try {
			$paramString = implode("','", array_map(function($param) {
				return addslashes($param);
			}, $params));
			
			$sql = "CALL `{$procedureName}`('{$paramString}')";
			return DB::select($sql);
		} catch (QueryException $e) {
			if ($e->getCode() == '42000' || strpos($e->getMessage(), '1305') !== false || strpos($e->getMessage(), 'does not exist') !== false) {
				Log::warning("Stored procedure {$procedureName} does not exist. Returning empty array.", [
					'procedure' => $procedureName,
					'params' => $params,
					'error' => $e->getMessage()
				]);
				return [];
			}
			Log::error("Stored procedure {$procedureName} failed", [
				'procedure' => $procedureName,
				'params' => $params,
				'error' => $e->getMessage()
			]);
			return [];
		} catch (\PDOException $e) {
			// FIX: Using fully qualified \PDOException instead of imported PDOException to avoid warning
			if ($e->getCode() == '42000' || strpos($e->getMessage(), '1305') !== false || strpos($e->getMessage(), 'does not exist') !== false) {
				Log::warning("Stored procedure {$procedureName} does not exist (PDO). Returning empty array.", [
					'procedure' => $procedureName,
					'params' => $params,
					'error' => $e->getMessage()
				]);
				return [];
			}
			Log::error("Stored procedure {$procedureName} failed with PDO error", [
				'procedure' => $procedureName,
				'params' => $params,
				'error' => $e->getMessage()
			]);
			return [];
		} catch (\Exception $e) {
			Log::error("Stored procedure {$procedureName} failed with unexpected exception", [
				'procedure' => $procedureName,
				'params' => $params,
				'error' => $e->getMessage()
			]);
			return [];
		}
	}

	function dateConvertFormtoDB($date){
		if(!empty($date)){
			return date("Y-m-d",strtotime(str_replace('/','-',$date)));
		}
	}

	function dateConvertDBtoForm($date){
		if(!empty($date)){
			$date = strtotime($date);
			return date('d/m/Y', $date);
		}
	}

	function employeeInfo(){
        return safeCallStoredProcedure('SP_getEmployeeInfo', [session('logged_session_data.employee_id')]);
    }
    function companyInfo(){
        return  json_decode(DB::table('company_master')->where('company_id',session('logged_session_data.company_id'))->get()->toJson(),true);
    }
    function getroleid(){
        return session('logged_session_data.role_id');
    }

	function permissionCheck(){

		$role_id = session('logged_session_data.role_id');
		return $result =  json_decode(DB::table('menus')->select('menu_url')
						->join('menu_permission', 'menu_permission.menu_id', '=', 'menus.id')
						->where('menu_permission.role_id', '=', $role_id)
						->whereNotNull('action')->get()->toJson(),true);

	}

	function showMenu(){
        $role_id = session('logged_session_data.role_id');
        $modules = json_decode(DB::table('modules')
        ->orderByRaw('priority')
        ->get()
        ->toJson(), true);
        $menus =  json_decode(DB::table('menus')
            ->select(DB::raw('menus.id, menus.name, menus.menu_url, menus.parent_id, menus.module_id'))
            ->join('menu_permission', 'menu_permission.menu_id', '=', 'menus.id')
            ->where('menu_permission.role_id',$role_id)
            ->where('menus.status',1)
            ->whereNull('action')
            ->orderBy('menus.id','ASC')
            ->get()->toJson(),true);


        $sideMenu = [];
        if($menus){
            foreach ($menus as $menu){
                if(!isset($sideMenu[$menu['module_id']])){
                    $moduleId = array_search($menu['module_id'], array_column($modules, 'id'));

                    $sideMenu[$menu['module_id']] = [];
                    $sideMenu[$menu['module_id']]['id'] = $modules[$moduleId]['id'];
                    $sideMenu[$menu['module_id']]['name'] = $modules[$moduleId]['name'];
                    $sideMenu[$menu['module_id']]['icon_class'] = $modules[$moduleId]['icon_class'];
                    $sideMenu[$menu['module_id']]['menu_url'] = '#';
                    $sideMenu[$menu['module_id']]['parent_id'] = '';
                    $sideMenu[$menu['module_id']]['module_id'] = $modules[$moduleId]['id'];
                    $sideMenu[$menu['module_id']]['sub_menu'] = [];
                }
                if($menu['parent_id'] == 0){
                    $sideMenu[$menu['module_id']]['sub_menu'][$menu['id']] = $menu;
                    $sideMenu[$menu['module_id']]['sub_menu'][$menu['id']]['sub_menu'] = [];
                }else{
                    array_push($sideMenu[$menu['module_id']]['sub_menu'][$menu['parent_id']]['sub_menu'], $menu);
                }

            }
        }
		
        return $sideMenu;
    }

    function convartMonthAndYearToWord($data){
        $monthAndYear    = explode('-',$data);

        $month          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month);
        $monthName      = $dateObj->format('F');
        $year           = $monthAndYear[0];

        return $monthAndYearName = $monthName." ".$year ;
    }


    function employeeAward(){
        return ['Employee of the Month'=>'Employee of the Month','Employee of the Year'=>'Employee of the Year','Best Employee'=>'Best Employee'];
    }


    function findMonthToAllDate($month){
        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));

        $target      = strtotime($start_date);
        $workingDate = [];
        while ($target <= strtotime(date("Y-m-d", strtotime($end_date)))) {
            $temp = [];
            $temp['date'] = date('Y-m-d', $target);
            $temp['day']  = date('d', $target);
            $temp['day_name']  =date('D', $target);
            $workingDate[] = $temp;
            $target += (60 * 60 * 24);
        }
        return $workingDate;
    }


    function findMonthToStartDateAndEndDate($month){
        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
        $data = [
            'start_date' =>$start_date,
            'end_date'   =>$end_date,
        ];
        return $data;
    }


?>
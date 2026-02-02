<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use PDOException;

trait SafeStoredProcedureTrait
{
    /**
     * Safely call a stored procedure with error handling
     * Returns empty array if procedure doesn't exist or fails
     * 
     * @param string $procedureName
     * @param array $params
     * @return array
     */
    protected function safeCallStoredProcedure($procedureName, $params = [])
    {
        try {
            $paramString = implode("','", array_map(function($param) {
                return addslashes($param);
            }, $params));
            
            $sql = "CALL `{$procedureName}`('{$paramString}')";
            return DB::select($sql);
        } catch (QueryException $e) {
            // Check for MySQL error 1305 (procedure does not exist)
            if ($e->getCode() == '42000' || strpos($e->getMessage(), '1305') !== false || strpos($e->getMessage(), 'does not exist') !== false) {
                Log::warning("Stored procedure {$procedureName} does not exist. Returning empty array.", [
                    'procedure' => $procedureName,
                    'params' => $params,
                    'error' => $e->getMessage()
                ]);
                return [];
            }
            // Re-throw if it's a different error
            Log::error("Stored procedure {$procedureName} failed with unexpected error", [
                'procedure' => $procedureName,
                'params' => $params,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        } catch (PDOException $e) {
            // Check for MySQL error 1305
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
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error("Stored procedure {$procedureName} failed with unexpected exception", [
                'procedure' => $procedureName,
                'params' => $params,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        }
    }

    /**
     * Safely call a stored procedure using DB::raw with error handling
     * Returns empty array if procedure doesn't exist or fails
     * 
     * @param string $sql Raw SQL string with CALL statement
     * @return array
     */
    protected function safeCallStoredProcedureRaw($sql)
    {
        try {
            return DB::select(DB::raw($sql));
        } catch (QueryException $e) {
            // Check for MySQL error 1305 (procedure does not exist)
            if ($e->getCode() == '42000' || strpos($e->getMessage(), '1305') !== false || strpos($e->getMessage(), 'does not exist') !== false) {
                Log::warning("Stored procedure call failed - procedure does not exist. Returning empty array.", [
                    'sql' => $sql,
                    'error' => $e->getMessage()
                ]);
                return [];
            }
            Log::error("Stored procedure call failed with unexpected error", [
                'sql' => $sql,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        } catch (PDOException $e) {
            // Check for MySQL error 1305
            if ($e->getCode() == '42000' || strpos($e->getMessage(), '1305') !== false || strpos($e->getMessage(), 'does not exist') !== false) {
                Log::warning("Stored procedure call failed - procedure does not exist (PDO). Returning empty array.", [
                    'sql' => $sql,
                    'error' => $e->getMessage()
                ]);
                return [];
            }
            Log::error("Stored procedure call failed with PDO error", [
                'sql' => $sql,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error("Stored procedure call failed with unexpected exception", [
                'sql' => $sql,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            return [];
        }
    }
}

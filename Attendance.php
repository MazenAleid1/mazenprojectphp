<?php 
require_once ("class/DBController.php");

class Attendance {
    private $db_handle;

    function __construct() {
        $this->db_handle = new DBController();
    }

   
    function addAttendance($attendance_date, $student_id, $present = 0, $absent = 0) {
        if(empty($attendance_date) || empty($student_id)) {
            return false; 
        }

        $query = "INSERT INTO tbl_attendance (attendance_date, student_id, present, absent) VALUES (?, ?, ?, ?)";
        $paramType = "siii";
        $paramValue = array($attendance_date, intval($student_id), intval($present), intval($absent));

        $insertId = $this->db_handle->insert($query, $paramType, $paramValue);
        return $insertId ?: false; 
    }

    
    function deleteAttendanceByDate($attendance_date) {
        if(empty($attendance_date)) return false;

        $query = "DELETE FROM tbl_attendance WHERE attendance_date = ?";
        $paramType = "s";
        $paramValue = array($attendance_date);

        $result = $this->db_handle->update($query, $paramType, $paramValue);
        return $result ? true : false;
    }

   
    function getAttendanceByDate($attendance_date) {
        if(empty($attendance_date)) return array();

        $query = "SELECT tbl_attendance.id, tbl_attendance.student_id, tbl_student.name, tbl_attendance.present, tbl_attendance.absent 
                  FROM tbl_attendance 
                  LEFT JOIN tbl_student ON tbl_attendance.student_id = tbl_student.id 
                  WHERE attendance_date = ? 
                  ORDER BY student_id";
        $paramType = "s";
        $paramValue = array($attendance_date);

        $result = $this->db_handle->runQuery($query, $paramType, $paramValue);
        return !empty($result) ? $result : array(); 
    }

   
    function getAttendance() {
        $sql = "SELECT attendance_date, SUM(present) AS present, SUM(absent) AS absent 
                FROM tbl_attendance 
                GROUP BY attendance_date 
                ORDER BY attendance_date";
        $result = $this->db_handle->runBaseQuery($sql);
        return !empty($result) ? $result : array();
    }
}
?>

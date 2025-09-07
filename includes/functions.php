<?php
function get_all_teachers() {
    global $conn;
    $teachers = [];
    
    $sql = "SELECT * FROM teachers ORDER BY submission_date DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $teachers[] = $row;
        }
    }
    
    return $teachers;
}

function get_all_schools() {
    global $conn;
    $schools = [];
    
    $sql = "SELECT * FROM schools ORDER BY submission_date DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $schools[] = $row;
        }
    }
    
    return $schools;
}

function get_system_stats() {
    global $conn;
    $stats = [];
    
    // عدد الأساتذة
    $sql = "SELECT COUNT(*) as total_teachers FROM teachers";
    $result = $conn->query($sql);
    $stats['total_teachers'] = $result->fetch_assoc()['total_teachers'];
    
    // عدد المدارس
    $sql = "SELECT COUNT(*) as total_schools FROM schools";
    $result = $conn->query($sql);
    $stats['total_schools'] = $result->fetch_assoc()['total_schools'];
    
    // التسجيلات الحديثة (آخر 7 أيام)
    $sql = "SELECT COUNT(*) as recent_submissions FROM teachers WHERE submission_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = $conn->query($sql);
    $stats['recent_submissions'] = $result->fetch_assoc()['recent_submissions'];
    
    return $stats;
}

function delete_teacher($id) {
    global $conn;
    
    $sql = "DELETE FROM teachers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    return $stmt->execute();
}

function delete_school($id) {
    global $conn;
    
    $sql = "DELETE FROM schools WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    return $stmt->execute();
}
?>
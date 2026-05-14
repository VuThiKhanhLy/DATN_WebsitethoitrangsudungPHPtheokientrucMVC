<?php
class VisitorModel extends BaseModel
{
    function tableName()
    {
        return 'visitors';
    }

    function tableField()
    {
        return '*';
    }

    function primaryKey()
    {
        return 'id';
    }

    /**
     * Increment visit count for the current day.
     * Only counts once per session to avoid inflated hits from simple refreshes.
     */
    public function incrementVisit()
    {
        $today = date('Y-m-d');
        
        // Use session to track if user already counted for this day
        if (Session::get('visit_counted') !== $today) {
            $sql = "INSERT INTO {$this->tableName()} (visit_date, visit_count) 
                    VALUES ('$today', 1) 
                    ON DUPLICATE KEY UPDATE visit_count = visit_count + 1";
            
            $this->db->query($sql);
            Session::set('visit_counted', $today);
        }
    }

    /**
     * Get the total number of visits since tracking began.
     */
    public function getTotalVisits()
    {
        $sql = "SELECT SUM(visit_count) as total FROM {$this->tableName()}";
        $res = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    /**
     * Get weekly visitor data for the radar chart.
     * Returns counts for the last 7 days.
     */
    public function getWeeklyVisits()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('l', strtotime($date));
            
            $sql = "SELECT visit_count FROM {$this->tableName()} WHERE visit_date = '$date'";
            $res = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
            
            $data[] = [
                'day' => $dayName,
                'count' => $res['visit_count'] ?? 0
            ];
        }
        return $data;
    }
    /**
     * Get the number of visits for the current day.
     */
    public function getTodayVisits()
    {
        $today = date('Y-m-d');
        $sql = "SELECT visit_count FROM {$this->tableName()} WHERE visit_date = '$today'";
        $res = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $res['visit_count'] ?? 0;
    }
}

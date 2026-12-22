<?php
class Database
{
	private $host = "localhost";
	private $username = "root";
	private $password = "";
	private $db_name = "volunteer";

    function connect()
    {
        $string = "mysql:host=$this->host;dbname=$this->db_name";
        try {
            $con = new PDO($string, $this->username, $this->password);
            return $con;
        } catch (PDOException $e) {
            echo "Database connection error";
            die;
        }
    }

    public function read($query, $data = [])
    {
        $con = $this->connect();
        try{
            $stm = $con->prepare($query);
            $check = $stm->execute($data);

            if ($check) {
                $result = $stm->fetchAll(PDO::FETCH_OBJ);
                if (is_array($result) && count($result) > 0) {
                    return $result;
                }
            }
        }catch(PDOException $e){
             echo "Database query error";
             die;
        }
        return false;
    }

    public function write($query, $data = [])
    {
        $con = $this->connect();
        try{
            $stm = $con->prepare($query);
            $check = $stm->execute($data);

            if ($check) {
                $id = $con->lastInsertId();
                return $id ? $id : true;
            }
        }catch(PDOException $e){
             echo "Database write error";
             die;
        }
        return false;
    }

    public function getAdminByUsername($username)
    {
        $result = $this->read("SELECT id, username, password FROM admins WHERE username = ?", [$username]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function getOrganizationByUsername($username)
    {
        $result = $this->read("SELECT * FROM organizations WHERE username = ?", [$username]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function getVolunteerByUsername($username)
    {
        $result = $this->read("SELECT * FROM volunteers WHERE username = ?", [$username]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function usernameExists($username)
    {
        if ($this->getAdminByUsername($username)) {
            return true;
        }
        if ($this->getOrganizationByUsername($username)) {
            return true;
        }
        if ($this->getVolunteerByUsername($username)) {
            return true;
        }
        return false;
    }

    public function volunteerEmailExists($email, $exceptId = 0)
    {
        $result = $this->read("SELECT id FROM volunteers WHERE email = ? AND id != ?", [$email, $exceptId]);
        if ($result) {
            return true;
        }
        return false;
    }

    public function organizationEmailExists($email, $exceptId = 0)
    {
        $result = $this->read("SELECT id FROM organizations WHERE email = ? AND id != ?", [$email, $exceptId]);
        if ($result) {
            return true;
        }
        return false;
    }

    public function createVolunteer($name, $username, $email, $phone, $address, $skills, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->write("INSERT INTO volunteers (name, username, email, phone, address, skills, cv_file, password) VALUES (?, ?, ?, ?, ?, ?, '', ?)", [$name, $username, $email, $phone, $address, $skills, $hashPassword]);
    }

    public function getAllOrganizations()
    {
        return $this->read("SELECT id, name, username, email, phone FROM organizations ORDER BY id");
    }

    public function createOrganization($name, $username, $email, $phone, $address, $description, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->write("INSERT INTO organizations (name, username, email, phone, address, description, password) VALUES (?, ?, ?, ?, ?, ?, ?)", [$name, $username, $email, $phone, $address, $description, $hashPassword]);
    }

    public function deleteOrganization($id)
    {
        return $this->write("DELETE FROM organizations WHERE id = ?", [$id]);
    }

    public function getOrganizationById($id)
    {
        $result = $this->read("SELECT * FROM organizations WHERE id = ?", [$id]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function updateOrganization($id, $name, $email, $phone, $address, $description)
    {
        return $this->write("UPDATE organizations SET name = ?, email = ?, phone = ?, address = ?, description = ? WHERE id = ?", [$name, $email, $phone, $address, $description, $id]);
    }

    public function updateOrganizationPassword($id, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->write("UPDATE organizations SET password = ? WHERE id = ?", [$hashPassword, $id]);
    }

    public function createJob($organizationId, $title, $description, $location, $requiredHours, $vacancies)
    {
        return $this->write("INSERT INTO jobs (organization_id, title, description, location, required_hours, vacancies) VALUES (?, ?, ?, ?, ?, ?)", [$organizationId, $title, $description, $location, $requiredHours, $vacancies]);
    }

    public function getJobsByOrganization($organizationId)
    {
        return $this->read("SELECT id, title, location, required_hours, vacancies, created_at FROM jobs WHERE organization_id = ? ORDER BY id DESC", [$organizationId]);
    }

    public function getAllJobs()
    {
        return $this->read("SELECT jobs.id, jobs.title, jobs.required_hours, jobs.location, jobs.vacancies, organizations.name AS organization FROM jobs INNER JOIN organizations ON jobs.organization_id = organizations.id ORDER BY jobs.id DESC");
    }

    public function getJobById($id)
    {
        $result = $this->read("SELECT jobs.*, organizations.name AS organization FROM jobs INNER JOIN organizations ON jobs.organization_id = organizations.id WHERE jobs.id = ?", [$id]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function getVolunteerById($id)
    {
        $result = $this->read("SELECT * FROM volunteers WHERE id = ?", [$id]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function updateVolunteer($id, $name, $email, $phone, $address, $skills)
    {
        return $this->write("UPDATE volunteers SET name = ?, email = ?, phone = ?, address = ?, skills = ? WHERE id = ?", [$name, $email, $phone, $address, $skills, $id]);
    }

    public function updateVolunteerPassword($id, $password)
    {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->write("UPDATE volunteers SET password = ? WHERE id = ?", [$hashPassword, $id]);
    }

    public function updateVolunteerCV($id, $cvFile)
    {
        return $this->write("UPDATE volunteers SET cv_file = ? WHERE id = ?", [$cvFile, $id]);
    }

    public function applicationUsesCV($cvFile)
    {
        $result = $this->read("SELECT id FROM applications WHERE cv_file = ?", [$cvFile]);
        if ($result) {
            return true;
        }
        return false;
    }

    public function deleteVolunteer($id)
    {
        return $this->write("DELETE FROM volunteers WHERE id = ?", [$id]);
    }

    public function getApplicationByJobAndVolunteer($jobId, $volunteerId)
    {
        $result = $this->read("SELECT * FROM applications WHERE job_id = ? AND volunteer_id = ?", [$jobId, $volunteerId]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function countApprovedApplications($jobId)
    {
        $result = $this->read("SELECT COUNT(*) AS total FROM applications WHERE job_id = ? AND status = 'approved'", [$jobId]);
        if ($result) {
            return (int)$result[0]->total;
        }
        return 0;
    }

    public function createApplication($jobId, $volunteerId, $message, $cvFile)
    {
        return $this->write("INSERT INTO applications (job_id, volunteer_id, message, cv_file, status) VALUES (?, ?, ?, ?, 'pending')", [$jobId, $volunteerId, $message, $cvFile]);
    }

    public function reapplyApplication($id, $message, $cvFile)
    {
        return $this->write("UPDATE applications SET message = ?, cv_file = ?, status = 'pending', applied_at = CURRENT_TIMESTAMP WHERE id = ?", [$message, $cvFile, $id]);
    }

    public function getApplicationsByVolunteer($volunteerId)
    {
        return $this->read("SELECT applications.id, applications.cv_file, applications.status, applications.applied_at, jobs.title, jobs.location, organizations.name AS organization FROM applications INNER JOIN jobs ON applications.job_id = jobs.id INNER JOIN organizations ON jobs.organization_id = organizations.id WHERE applications.volunteer_id = ? ORDER BY applications.applied_at DESC", [$volunteerId]);
    }

    public function countApplicationsByVolunteer($volunteerId)
    {
        $result = $this->read("SELECT COUNT(*) AS total FROM applications WHERE volunteer_id = ?", [$volunteerId]);
        if ($result) {
            return (int)$result[0]->total;
        }
        return 0;
    }

    public function countApprovedByVolunteer($volunteerId)
    {
        $result = $this->read("SELECT COUNT(*) AS total FROM applications WHERE volunteer_id = ? AND status = 'approved'", [$volunteerId]);
        if ($result) {
            return (int)$result[0]->total;
        }
        return 0;
    }

    public function countPendingByVolunteer($volunteerId)
    {
        $result = $this->read("SELECT COUNT(*) AS total FROM applications WHERE volunteer_id = ? AND status = 'pending'", [$volunteerId]);
        if ($result) {
            return (int)$result[0]->total;
        }
        return 0;
    }

    public function getApplicationForVolunteer($id, $volunteerId)
    {
        $result = $this->read("SELECT * FROM applications WHERE id = ? AND volunteer_id = ?", [$id, $volunteerId]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function cancelApplication($id, $volunteerId)
    {
        return $this->write("UPDATE applications SET status = 'cancelled' WHERE id = ? AND volunteer_id = ? AND status = 'pending'", [$id, $volunteerId]);
    }

    public function getApplicationsByOrganization($organizationId)
    {
        return $this->read("SELECT applications.id, applications.message, applications.cv_file, applications.status, applications.applied_at, jobs.id AS job_id, jobs.title, jobs.vacancies, volunteers.name, volunteers.email, volunteers.phone, volunteers.skills FROM applications INNER JOIN jobs ON applications.job_id = jobs.id INNER JOIN volunteers ON applications.volunteer_id = volunteers.id WHERE jobs.organization_id = ? ORDER BY applications.applied_at DESC", [$organizationId]);
    }

    public function getApplicationForOrganization($id, $organizationId)
    {
        $result = $this->read("SELECT applications.*, jobs.vacancies, jobs.organization_id FROM applications INNER JOIN jobs ON applications.job_id = jobs.id WHERE applications.id = ? AND jobs.organization_id = ?", [$id, $organizationId]);
        if ($result) {
            return $result[0];
        }
        return false;
    }

    public function updateApplicationStatus($id, $status)
    {
        return $this->write("UPDATE applications SET status = ? WHERE id = ?", [$status, $id]);
    }

    public function countJobs()
    {
        $result = $this->read("SELECT COUNT(*) AS total FROM jobs");
        if ($result) {
            return (int)$result[0]->total;
        }
        return 0;
    }
}

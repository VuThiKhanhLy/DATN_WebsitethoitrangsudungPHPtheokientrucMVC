<?php
class AddressModel extends BaseModel
{
    function tableName()
    {
        return 'user_address';
    }

    function tableField()
    {
        return '*';
    }

    function primaryKey()
    {
        return 'id';
    }

    // Get all addresses for a specific user, ordered by default first, then newest
    function getAllByUser($user_id)
    {
        return $this->db->table($this->tableName())
                        ->where('user_id', '=', $user_id)
                        ->orderBy('is_default', 'DESC')
                        ->orderBy('created_at', 'DESC')
                        ->get();
    }

    // Get a specific address
    function getOneAddress($id, $user_id)
    {
        return $this->db->table($this->tableName())
                        ->where('id', '=', $id)
                        ->where('user_id', '=', $user_id)
                        ->getOne();
    }

    // Get the default address for a user
    function getDefault($user_id)
    {
        return $this->db->table($this->tableName())
                        ->where('user_id', '=', $user_id)
                        ->where('is_default', '=', 1)
                        ->getOne();
    }

    // Add a new address
    function addAddress($user_id, $data)
    {
        $data['user_id'] = $user_id;

        // If it's the first address or set as default, ensure others are not default
        if (!empty($data['is_default']) && $data['is_default'] == 1) {
            $this->resetDefault($user_id);
        } else {
            // Check if user has no addresses, make this one default automatically
            $existing = $this->getAllByUser($user_id);
            if (empty($existing)) {
                $data['is_default'] = 1;
            }
        }

        return $this->db->create($this->tableName(), $data);
    }

    // Update an existing address
    function updateAddress($id, $user_id, $data)
    {
        // Check if address belongs to user
        $address = $this->getOneAddress($id, $user_id);
        if (empty($address)) return false;

        // If setting to default, reset others
        if (isset($data['is_default']) && $data['is_default'] == 1) {
            $this->resetDefault($user_id);
        }

        return $this->db->findAndUpdate($this->tableName(), $data, ['id' => $id, 'user_id' => $user_id]);
    }

    // Set an address as default
    function setDefault($id, $user_id)
    {
        // 1. Reset all to 0
        $this->resetDefault($user_id);
        
        // 2. Set the chosen one to 1
        return $this->db->findAndUpdate($this->tableName(), ['is_default' => 1], ['id' => $id, 'user_id' => $user_id]);
    }

    // Private helper to remove default status from all a user's addresses
    private function resetDefault($user_id)
    {
        // Use the db instance to find and update
        $this->db->findAndUpdate($this->tableName(), ['is_default' => 0], ['user_id' => $user_id]);
    }

    // Delete an address
    function deleteAddress($id, $user_id)
    {
        $address = $this->getOneAddress($id, $user_id);
        if (empty($address)) return false;

        $success = $this->db->findAndDelete($this->tableName(), ['id' => $id, 'user_id' => $user_id]);
        
        // If we deleted the default address, make the newest remaining address the default
        if ($success && $address['is_default'] == 1) {
            $remaining = $this->getAllByUser($user_id);
            if (!empty($remaining)) {
                $this->setDefault($remaining[0]['id'], $user_id);
            }
        }
        
        return $success;
    }
}

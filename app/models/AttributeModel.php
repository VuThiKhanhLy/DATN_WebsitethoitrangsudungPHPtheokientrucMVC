<?php
class AttributeModel extends BaseModel
{

    use SweetAlert;
    public function tableName()
    {
        return 'attribute';
    }
    public function tableField()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'id';
    }
    function getAllAttribute()
    {
        return $this->db->table($this->tableName())->orderBy('id', 'DESC')->get();
    }

    function getAllAttributeWithValues()
    {
        $attributes = $this->getAllAttribute();
        if (!empty($attributes)) {
            foreach ($attributes as &$attribute) {
                $attribute['values'] = $this->getAttributeValue($attribute['id']);
            }
        }
        return $attributes;
    }

    function getAllAttributeValue()
    {
        return $this->db->table('attribute_value')->get();
    }



    function getOneAttribute($id)
    {
        return $this->db->findById($this->tableName(), $id, $this->tableField());
    }


    function addNameAttribute($data)
    {
        return $this->db->create($this->tableName(), $data);
    }



    function updateNameAttribute($id, $data)
    {
        return $this->db->findAndUpdate($this->tableName(), $data, ['id' => $id]);
    }

    function deleteNameAttribute($id)
    {
        $deleName = $this->db->findIdAndDelete($this->tableName(), $id);
        $deleValue = $this->db->findAndDelete('attribute_value', ['attribute_id' => $id]);

        if ($deleName && $deleValue) {
            return true;
        }
        return false;
    }

    function getAttributeValue($id)
    {
        return $this->db->table('attribute_value')->where('attribute_id', '=', $id)->orderBy('id', 'ASC')->get();
    }

    function getOneAttributeValue($id)
    {
        return $this->db->findById('attribute_value', $id, 'id, value_name, attribute_id');
    }
    function deleteAttributeValue($id)
    {
        return $this->db->findIdAndDelete('attribute_value', $id);
    }
}

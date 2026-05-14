<?php
class StoreCustomModel extends BaseModel
{

    function tableName()
    {
        return 'store_custom';
    }
    function tableField()
    {
        return '*';
    }
    function primaryKey()
    {
        return 'id';
    }

    function getAllStoreCustom()
    {
        return $this->db->table($this->tableName())->getOne();
    }

    function getAllBanner()
    {
        return $this->db->table('banner')
            ->orderBy("CASE WHEN position = 'slider' THEN 1 WHEN position = 'middle' THEN 2 WHEN position = 'bottom' THEN 3 ELSE 4 END ASC, id", 'DESC')
            ->get();
    }

    function getBannersByPosition($position)
    {
        return $this->db->table('banner')->where('position', '=', $position)->orderBy('id', 'DESC')->get();
    }

    function updateStoreCustom($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }

    function addNewBanner($data)
    {
        return $this->db->create('banner', $data);
    }

    function updateBanner($id, $data)
    {
        return $this->db->findByIdAndUpdate('banner', $id, $data);
    }

    function deleteBanner($id)
    {
        return $this->db->findIdAndDelete('banner', $id);
    }
}

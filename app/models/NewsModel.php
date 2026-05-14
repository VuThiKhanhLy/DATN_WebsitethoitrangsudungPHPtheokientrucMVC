<?php
class NewsModel extends BaseModel
{


    public function tableName()
    {
        return 'news';
    }
    public function tableField()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'id';
    }

    function getAllNews()
    {
        return $this->db->table($this->tableName())->select('user.fullname, news.id, news.slug, news.title, news.content, news.thumb, news.create_at, news.view, news.status')->join('user', 'news.user_id = user.id')->where('news.status', '=', '1')->orderBy('news.id', 'DESC')->get();
    }

    function getTopNewsByView()
    {
        return $this->db->table($this->tableName())->select('news.id, news.slug, news.title, news.create_at, news.view')->where('news.status', '=', '1')->orderBy('news.view', 'DESC')->get();
    }

    function searchNews($keyword)
    {
        $kw = '%' . str_replace(['\\', '%', '_', "'"], ['\\\\', '\\%', '\\_', "\\'"], trim($keyword)) . '%';
        $sql = "SELECT user.fullname, news.id, news.slug, news.title, news.content, news.thumb, news.create_at, news.view, news.status
                FROM news
                INNER JOIN user ON news.user_id = user.id
                WHERE news.status = '1'
                  AND (news.title LIKE '$kw' OR news.content LIKE '$kw')
                ORDER BY
                    CASE WHEN news.title LIKE '$kw' THEN 0 ELSE 1 END,
                    news.view DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function getNewsUser($id)
    {
        $sql = "SELECT user.fullname, user.avatar, news.id, news.title, news.content, news.thumb, news.slug, news.create_at, news.view, news.status FROM news INNER JOIN user ON news.user_id = user.id WHERE news.id = $id ";
        $data = $this->db->query($sql);

        return $data->fetch(PDO::FETCH_ASSOC);
    }

    function getOneNews($id)
    {
        return $this->db->findById($this->tableName(), $id, 'id, title, content, thumb, status');
    }

    function addNewNews($data)
    {
        return $this->db->create($this->tableName(), $data);
    }
    function updateNews($id, $data)
    {
        return $this->db->findByIdAndUpdate($this->tableName(), $id, $data);
    }
    function deleteNews($id)
    {
        return $this->db->findIdAndDelete($this->tableName(), $id);
    }
}

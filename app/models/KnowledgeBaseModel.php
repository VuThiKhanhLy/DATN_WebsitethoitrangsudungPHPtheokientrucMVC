<?php
class KnowledgeBaseModel extends BaseModel
{
    public function tableName()
    {
        return 'knowledge_base';
    }

    public function tableField()
    {
        return '*';
    }

    public function primaryKey()
    {
        return 'id';
    }

    /**
     * Search relevant context using a combination of Keyword filtering 
     * and Semantic Similarity to optimize performance and prevent crashes.
     */
    public function searchContext($queryEmbedding, $keywords = '', $limit = 5)
    {
        // 1. Keyword Pre-filter to reduce the set for expensive similarity math
        $selector = $this->db->table($this->tableName())->select('id, content, metadata, embedding');
        
        if (!empty($keywords)) {
            $words = explode(' ', $keywords);
            foreach ($words as $word) {
                if (strlen($word) > 2) {
                    $selector->whereLike('content', '%' . $word . '%');
                }
            }
        }

        $candidates = $selector->limit(50)->get(); // Get top 50 matches by keyword first
        
        if (empty($candidates)) {
            // Fallback: If no keywords match, just get the most recent/relevant 50 to avoid empty result
            $candidates = $this->db->table($this->tableName())->select('id, content, metadata, embedding')->limit(50)->get();
        }

        if (empty($candidates) || empty($queryEmbedding)) return [];

        $matches = [];
        foreach ($candidates as $row) {
            $embedBytes = json_decode($row['embedding'], true);
            if (!$embedBytes) continue;
            
            $similarity = $this->cosineSimilarity($queryEmbedding, $embedBytes);
            $matches[] = [
                'id' => $row['id'],
                'content' => $row['content'],
                'metadata' => json_decode($row['metadata'], true),
                'score' => $similarity
            ];
        }

        // Sort by score descending
        usort($matches, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_slice($matches, 0, $limit);
    }

    private function cosineSimilarity($vec1, $vec2)
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;
        foreach ($vec1 as $i => $val) {
            $dotProduct += $val * $vec2[$i];
            $normA += $val * $val;
            $normB += $vec2[$i] * $vec2[$i];
        }
        if ($normA == 0 || $normB == 0) return 0;
        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }

    /**
     * Store new knowledge chunk with optional embedding
     */
    public function addKnowledge($content, $metadata = [], $embedding = null)
    {
        return $this->db->create($this->tableName(), [
            'content' => $content,
            'metadata' => json_encode($metadata),
            'embedding' => json_encode($embedding)
        ]);
    }

    public function clearAll()
    {
        $sql = "TRUNCATE TABLE " . $this->tableName();
        return $this->db->query($sql);
    }
}

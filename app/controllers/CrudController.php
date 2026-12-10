<?php
class CrudController { private PDO $pdo; private string $entity; private string $table; private string $pk; private array $fields; public function __construct(PDO $pdo,string $entity,string $table,string $pk,array $fields){$this->pdo=$pdo;$this->entity=$entity;$this->table=$table;$this->pk=$pk;$this->fields=$fields;}
 
public function index(): void
{
    require_login();

    $search = trim($_GET['search'] ?? '');

    if ($this->entity === 'Match') {

        $sql = "
            SELECT
                m.*,
                l.name AS league_name,
                ht.name AS home_name,
                at.name AS away_name
            FROM matches m
            JOIN leagues l ON l.league_id = m.league_id
            JOIN teams ht ON ht.team_id = m.home_team_id
            JOIN teams at ON at.team_id = m.away_team_id
        ";

        if ($search !== '') {
            $sql .= "
                WHERE l.name LIKE ?
                OR ht.name LIKE ?
                OR at.name LIKE ?
            ";
            
            $stmt = $this->pdo->prepare(
                $sql . " ORDER BY m.match_date DESC"
            );

            $like = '%' . $search . '%';
            $stmt->execute([$like, $like, $like]);

            $rows = $stmt->fetchAll();

        } else {
            $stmt = $this->pdo->prepare(
                $sql . " ORDER BY m.match_date DESC"
            );

            $stmt->execute();
            $rows = $stmt->fetchAll();
        }

    } else {
        $rows = $this->pdo->query(
            'SELECT * FROM ' . $this->table .
            ' ORDER BY ' . $this->pk . ' DESC'
        )->fetchAll();
    }

    page_header($this->entity . ' Management');

    require __DIR__ . '/../views/crud/list.php';

    page_footer();
}

 public function form(): void { require_admin();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$row=[];if($id){$s=$this->pdo->prepare('SELECT * FROM '.$this->table.' WHERE '.$this->pk.'=?');$s->execute([$id]);$row=$s->fetch()?:[];if(!$row){http_response_code(404);exit('Record not found.');}}$error='';if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$data=[];foreach($this->fields as $f=>$meta)$data[$f]=trim($_POST[$f]??'');$error=$this->validate($data);if(!$error){try{if($id){$sets=implode(',',array_map(fn($f)=>$f.'=?',array_keys($data)));$vals=array_values($data);$vals[]=$id;$s=$this->pdo->prepare('UPDATE '.$this->table.' SET '.$sets.' WHERE '.$this->pk.'=?');$s->execute($vals);}else{$cols=implode(',',array_keys($data));$marks=implode(',',array_fill(0,count($data),'?'));$s=$this->pdo->prepare('INSERT INTO '.$this->table.'('.$cols.') VALUES('.$marks.')');$s->execute(array_values($data));}flash($this->entity.' saved successfully.');redirect('index.php?route='.$this->pluralRoute());}catch(PDOException $e){$error='Could not save record. Check duplicate values, dates and related records.';}}$row=array_merge($row,$data);}page_header(($id?'Edit ':'Add ').$this->entity);require __DIR__.'/../views/crud/form.php';page_footer(); }
 private function validate(array $d): string {foreach($d as $v)if($v==='')return 'Please complete all required fields.';if($this->entity==='League'&&$d['end_date']<$d['start_date'])return 'End date must be on or after start date.';if($this->entity==='Match'){if($d['home_team_id']===$d['away_team_id'])return 'A team cannot play against itself.';foreach(['home_score','away_score'] as $s)if($d[$s]!==''&&(!ctype_digit($d[$s])||(int)$d[$s]<0))return 'Scores must be zero or a positive whole number.';}return '';}
 public function delete(): void {require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('POST required.');}verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if($id){try{$s=$this->pdo->prepare('DELETE FROM '.$this->table.' WHERE '.$this->pk.'=?');$s->execute([$id]);flash($this->entity.' deleted.');}catch(PDOException $e){flash('Cannot delete this record because related matches may use it.');}}redirect('index.php?route='.$this->pluralRoute());}
 public function fields(): array{return $this->fields;} public function entity(): string{return $this->entity;} public function pluralRoute(): string{return $this->entity==='Match'?'matches':strtolower($this->entity).'s';}
}

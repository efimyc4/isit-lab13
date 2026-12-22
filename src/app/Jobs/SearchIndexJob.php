<?php
declare(strict_types=1);
namespace App\Jobs;
use App\Core\Search;
final class SearchIndexJob {
 public function handle(array $payload,string $jobId,int $attempt): void {
  $id=(int)$payload['id']; $doc=Search::attendanceDocument($id);
  if($doc===null) Search::deleteDocument($id); else Search::indexDocument($doc);
 }
}

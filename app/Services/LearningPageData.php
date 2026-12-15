<?php
namespace App\Services;

/** Read-only presentation model; mutations remain in the existing backend services. */
final class LearningPageData
{
    public static function forUser(array $user, bool $dashboard=false): array
    {
        $s = new LearningService();
        return [
            'user'=>$user, 'data'=>$s->discovery($user),
            'quizzes'=>$s->rows('quizzes',['publication_status'=>'published'],'display_order'),
            'assignments'=>$s->rows('assignments',['publication_status'=>'published'],'display_order'),
            'attempts'=>$s->rows('quiz_attempts',['user_id'=>$user['id']],'id DESC'),
            'submissions'=>$s->rows('submissions',['user_id'=>$user['id']]),
            'moduleTitles'=>array_column($s->rows('modules',['publication_status'=>'published'],'display_order'),'title','id'),
            'completedIds'=>array_map('intval',array_column($s->rows('learning_progress',['user_id'=>$user['id']]),'material_id')),
            'dashboard'=>$dashboard,
        ];
    }
}

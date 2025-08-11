import React from 'react';
import { Link, useForm } from '@inertiajs/react';

export default function Show({ project, tasks }){
  return (
    <div className="p-6 space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-xl font-semibold">{project.name}</h1>
        </div>
        <Link className="text-sm underline" href={route('timeline.project', project.id)}>Project Timeline</Link>
      </div>

      <div className="rounded-2xl bg-white shadow p-4 overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="text-left text-gray-500">
              <th>Task</th><th>Assignee</th><th>Priority</th><th>Est. Days</th><th>Due</th><th>Status</th>
            </tr>
          </thead>
          <tbody>
            {tasks.map(t => (
              <tr key={t.id} className="border-t">
                <td className="py-2">{t.name}</td>
                <td>{t.assignee?.name ?? '—'}</td>
                <td><span className={"px-2 py-1 rounded-full text-xs "+(t.priority==='P1'?'bg-red-100':t.priority==='P2'?'bg-amber-100':'bg-teal-100')}>{t.priority}</span></td>
                <td>{t.est_days}</td>
                <td>{t.due_date ?? '—'}</td>
                <td>{t.status}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

import React from 'react';
import { Link } from '@inertiajs/react';

export default function Index({ projects }){
  return (
    <div className="p-6">
      <div className="flex items-center justify-between mb-4">
        <h1 className="text-xl font-semibold">Projects</h1>
        <Link href={route('projects.create')} className="px-3 py-2 rounded bg-black text-white">New Project</Link>
      </div>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {projects.data.map(p => (
          <Link key={p.id} href={route('projects.show', p.id)} className="rounded-2xl border bg-white shadow p-4 hover:shadow-md">
            <div className="text-base font-medium">{p.name}</div>
            <div className="text-sm text-gray-500 mt-1">Tasks: {p.tasks_count} | Done: {p.done_tasks_count}</div>
          </Link>
        ))}
      </div>
    </div>
  );
}

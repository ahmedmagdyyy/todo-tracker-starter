import React from 'react';

export default function Timeline({ project, items }){
  const min = Math.min(...items.map(i => new Date(i.start).getTime()));
  const max = Math.max(...items.map(i => new Date(i.end).getTime()));
  const range = max - min || 1;
  return (
    <div className="p-6">
      <h1 className="text-xl font-semibold mb-4">{project.name} — Timeline</h1>
      <div className="relative w-full border rounded-2xl bg-white p-4 overflow-x-auto">
        {items.map(i => {
          const left = ((new Date(i.start).getTime()-min)/range)*100;
          const width = ((new Date(i.end).getTime()-new Date(i.start).getTime())/range)*100;
          return (
            <div key={i.id} className="my-3">
              <div className="text-xs mb-1 text-gray-600">{i.label}</div>
              <div className="relative h-3 bg-gray-100 rounded">
                <div className="absolute top-0 h-3 rounded bg-black/70" style={{left:`${left}%`, width:`${width}%`}} />
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
}

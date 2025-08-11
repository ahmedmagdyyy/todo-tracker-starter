import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';

export default function TeamIndex({ users }){
  const { data, setData, post, processing } = useForm({ name:'', email:'', password:'', role:'' });
  return (
    <div className="p-6 space-y-6">
      <h1 className="text-xl font-semibold">Team</h1>
      <div className="rounded-2xl bg-white shadow p-4">
        <div className="grid md:grid-cols-2 gap-3">
          <input className="border rounded p-2" placeholder="Name" value={data.name} onChange={e=>setData('name', e.target.value)} />
          <input className="border rounded p-2" placeholder="Email" value={data.email} onChange={e=>setData('email', e.target.value)} />
          <input className="border rounded p-2" placeholder="Temp Password" value={data.password} onChange={e=>setData('password', e.target.value)} />
          <select className="border rounded p-2" value={data.role} onChange={e=>setData('role', e.target.value)}>
            <option value="">Select role</option>
            {['Manager','Senior Front End','Senior Back End','Senior Mobile App','Front End Developer','Back End Developer','UI/UX','Mobile App Developer','SEO'].map(r=>(
              <option key={r} value={r}>{r}</option>
            ))}
          </select>
        </div>
        <button disabled={processing} onClick={()=>post('/team')} className="mt-3 px-3 py-2 rounded bg-black text-white">Add Member</button>
      </div>

      <div className="rounded-2xl bg-white shadow p-4 overflow-x-auto">
        <table className="w-full text-sm">
          <thead><tr className="text-left text-gray-500"><th>Name</th><th>Email</th><th>Roles</th></tr></thead>
          <tbody>
            {users.map(u => (
              <tr key={u.id} className="border-t"><td className="py-2">{u.name}</td><td>{u.email}</td><td>{u.roles?.map(r=>r.name).join(', ')}</td></tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

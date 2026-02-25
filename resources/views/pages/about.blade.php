@extends('layouts.master')

@section('title', 'About Us - OVPSAS')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg border-l-8 border-[#800000]">
                <div class="p-8 md:p-10">
                    <h1 class="text-3xl font-bold text-[#800000] mb-6 flex items-center gap-3">
                        <span class="w-2 h-8 bg-[#FCD116]"></span>
                        About the Office
                    </h1>
                    <p class="mb-6 text-gray-700 leading-relaxed text-justify">
                        Welcome to the <strong>Office of the Vice President for Student Affairs and Services (OVPSAS)</strong>.<br>
                        We are dedicated to providing a supportive and enriching environment for all students at the Polytechnic University of the Philippines.
                    </p>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        The Polytechnic University of the Philippines (PUP) is a government educational institution governed by Republic Act Number 8292 known as the Higher Education Modernization Act of 1997, and its Implementing Rules and Regulations contained in the Commission on Higher Education Memorandum Circular No. 4, series 1997. PUP is one of the country's highly competent educational institutions. The PUP Community is composed of the Board of Regents, University Officials, Administrative and Academic Personnel, Students, various Organizations, and the Alumni.<br><br>
                        Governance of PUP is vested upon the Board of Regents, which exercises policy-making functions to carry out the mission and programs of the University by virtue of RA 8292 granted by the Commission on Higher Education. The University is administered by an appointed President by virtue of RA 8292 and is assisted by an Executive Vice President and the Vice Presidents for Academic Affairs, Student Services, Administration, Research, Extension and Development, and Finance.
                    </p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white shadow-lg sm:rounded-lg border-l-8 border-[#800000] p-8">
                    <h2 class="text-2xl font-bold text-[#800000] mb-4 flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-[#FCD116]"></span>
                        Our Vision
                    </h2>
                    <p class="text-gray-800 italic text-lg text-justify">
                        PUP: The National Polytechnic University
                    </p>
                </div>

                <div class="bg-white shadow-lg sm:rounded-lg border-l-8 border-[#800000] p-8">
                    <h2 class="text-2xl font-bold text-[#800000] mb-4 flex items-center gap-3">
                        <span class="w-1.5 h-6 bg-[#FCD116]"></span>
                        Our Mission
                    </h2>
                    <p class="text-gray-700 italic leading-relaxed whitespace-pre-line text-justify text-sm">
                        Ensuring inclusive and equitable quality education and promoting lifelong learning opportunities through a re-engineered polytechnic university by committing to:
                        • provide democratized access to educational opportunities for the holistic development of individuals with global perspective
                        • offer industry-oriented curricula that produce highly-skilled professionals with managerial and technical capabilities and a strong sense of public service for nation building
                        • embed a culture of research and innovation
                        • continuously develop faculty and employees with the highest level of professionalism
                        • engage public and private institutions and other stakeholders for the attainment of social development goal
                        • establish a strong presence and impact in the international academic community
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-lg sm:rounded-lg border-l-8 border-[#800000]">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-[#800000] mb-4 flex items-center gap-3">
                        <span class="w-2 h-7 bg-[#FCD116]"></span>
                        The PUP Philosophy
                    </h2>
                    <p class="text-gray-700 italic leading-relaxed whitespace-pre-line text-justify">
                        As a state university, the Polytechnic University of the Philippines believes that:
                        Education is an instrument for the development of the citizenry and for the enhancement of nation building; and
                        That meaningful growth and transformation of the country are best achieved in an atmosphere of brotherhood, peace, freedom, justice and nationalist-oriented education imbued with the spirit of humanist internationalism.
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-lg sm:rounded-lg border-l-8 border-[#800000]">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-[#800000] mb-8 flex items-center gap-3">
                        <span class="w-2 h-7 bg-[#FCD116]"></span>
                        The Board of Regents
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-10">
                        
                        <div class="space-y-8">
                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Ricmar P. Aquino, Ph.D.</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Chairperson</p>
                                <p class="text-xs font-bold text-gray-700 leading-snug">Commissioner, Commission on Higher Education (CHED)</p>
                                <p class="text-[10px] text-gray-400 mt-1">Higher Education Development Center Building, C.P. Garcia, UP Campus, Diliman, Quezon City</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Manuel M. Muhi, DTech., ASEAN Engr.</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Vice Chairperson</p>
                                <p class="text-xs font-bold text-gray-700">President, Polytechnic University of the Philippines</p>
                                <p class="text-[10px] text-gray-400 mt-1">Sta. Mesa, Manila</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Lorna Regina "Loren" B. Legarda</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700 leading-snug">Senator of the Republic of the Philippines</p>
                                <p class="text-xs text-gray-700 leading-snug">Chairperson, Senate Committee on Higher, Technical and Vocational Education</p>
                                <p class="text-[10px] text-gray-400 mt-1">GSIS Bldg., Financial Center, Diokno Blvd., Pasay City</p>
                                <p class="text-[10px] text-gray-500 font-bold mt-1">Represented by: Hon. Alan Peter S. Cayetano</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Jude A. Acidre</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700">Representative, Tingog Partylist</p>
                                <p class="text-xs text-gray-700 leading-snug">Chairperson, House Committee on Higher and Technical Education</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">Room SW-206 House of Representatives, Quezon City</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Maria Monica P. Pagunsan</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700">Undersecretary/Director</p>
                                <p class="text-xs text-gray-700 leading-snug">Department of Economy, Planning and Development (DEPDev, formerly National Economic and Development Authority)</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">12th St., J. Escriva Drive, Ortigas Center, Pasig City 1605</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Romelen T. Tresvalles</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700">Director, Department of Science and Technology-National Capital Region (DOST-NCR)</p>
                            </div>
                        </div>

                        <div class="space-y-8">
                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. May M. Paez</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700">Private Sector Representative</p>
                                <p class="text-xs text-gray-700">Head, Risk and Controls, PMFTC Inc. (affiliate of Philip Morris International)</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Ronald V. Laurel</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member</p>
                                <p class="text-xs text-gray-700">Private Sector Representative</p>
                                <p class="text-xs text-gray-700">President, Minds at Work, The Laurel Center for Education and Training Inc.</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Jean Paul G. Martirez</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member, Alumni Sector Representative</p>
                                <p class="text-xs text-gray-700">President, Federation of Alumni Association in PUP, Inc (FEDAAPI)</p>
                                <p class="text-xs text-gray-700 leading-snug"></p>
                                <p class="text-[10px] text-gray-400 mt-1"></p>
                                <p class="text-[10px] text-gray-500 font-bold mt-1"></p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Ramir M. Cruz</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member, Faculty Sector Representative</p>
                                <p class="text-xs text-gray-700">President, PUP Federated Faculty Association, Inc.</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">PUP Institute of Technology, Pureza St., Sta. Mesa, Manila</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Hon. Michael Troy C. Cabangon</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">Member, Student Sector Representative</p>
                                <p class="text-xs text-gray-700">President, President, Alyansa ng Nagkakaisang Konseho ng PUP (ANAK-PUP)</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">Room 211, 2nd Floor, Charlie Del Rosario Building, PUP Sta. Mesa, Manila</p>
                            </div>

                            <div class="flex flex-col pb-4">
                                <h3 class="text-base font-bold text-gray-900">Assoc. Prof. Rolando M. Covero, Jr.</h3>
                                <p class="text-[#800000] font-bold text-[10px] uppercase tracking-widest mb-1">University / Board Secretary</p>
                                <p class="text-[10px] text-gray-400 mt-1 italic">Room S-206, South Wing, Main Building PUP Sta. Mesa, Manila</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection